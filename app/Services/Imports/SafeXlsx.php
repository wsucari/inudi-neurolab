<?php

namespace App\Services\Imports;

use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use XMLReader;
use ZipArchive;

final class SafeXlsx
{
    private const MAX_ENTRIES = 500;

    private const MAX_BYTES = 20_000_000;

    private const MAX_PART_BYTES = 10_000_000;

    public static function load(string $path, int $maxRows, int $maxColumns, ?string $sheetName = null, int $maxSheets = 1): Spreadsheet
    {
        self::inspect($path, $maxRows, $maxColumns, $maxSheets);
        $reader = new Xlsx;
        $reader->setReadDataOnly(true);
        $reader->setIncludeCharts(false);
        $reader->setReadEmptyCells(false);
        $reader->setReadFilter(new class($maxRows, $maxColumns) implements IReadFilter
        {
            public function __construct(private int $rows, private int $columns) {}

            public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
            {
                return $row >= 1 && $row <= $this->rows
                    && Coordinate::columnIndexFromString($columnAddress) <= $this->columns;
            }
        });
        if ($sheetName !== null) {
            $reader->setLoadSheetsOnly($sheetName);
        }

        $book = null;
        try {
            $info = $reader->listWorksheetInfo($path);
            if (count($info) < 1 || count($info) > $maxSheets) {
                throw new InvalidArgumentException('Cantidad de hojas no permitida.');
            }
            $selected = $sheetName === null ? $info[0] : collect($info)->firstWhere('worksheetName', $sheetName);
            if (! $selected || $selected['totalRows'] > $maxRows || $selected['totalColumns'] > $maxColumns) {
                throw new InvalidArgumentException('La hoja no existe o supera el límite de filas o columnas.');
            }
            $book = $reader->load($path);
            $sheet = $sheetName === null ? $book->getSheet(0) : $book->getSheetByName($sheetName);
            if (! $sheet) {
                throw new InvalidArgumentException('La hoja requerida no existe.');
            }
            // Solo se devuelven datos. Ninguna fórmula se calcula y ningún vínculo se conserva.
            foreach ($sheet->getCellCollection()->getCoordinates() as $coordinate) {
                $cell = $sheet->getCell($coordinate);
                self::value($cell);
                $cell->setHyperlink(null);
            }

            return $book;
        } catch (InvalidArgumentException $exception) {
            $book?->disconnectWorksheets();
            throw $exception;
        } catch (\Throwable $exception) {
            $book?->disconnectWorksheets();
            throw new InvalidArgumentException('No se pudo leer el libro XLSX. Revise su formato y sus límites.');
        }
    }

    public static function value(Cell $cell): string|int|float|null
    {
        if ($cell->getDataType() === DataType::TYPE_FORMULA) {
            throw new InvalidArgumentException('No se permiten fórmulas en el archivo.');
        }
        $value = $cell->getValue();
        if ($value instanceof RichText) {
            $value = $value->getPlainText();
        }
        if ($value === null) {
            return null;
        }
        if (! is_string($value) && ! is_int($value) && ! is_float($value)) {
            throw new InvalidArgumentException('El archivo contiene un tipo de celda no permitido.');
        }
        if (is_float($value) && ! is_finite($value)) {
            throw new InvalidArgumentException('El archivo contiene un número no válido.');
        }
        if (is_string($value) && (! mb_check_encoding($value, 'UTF-8') || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', $value))) {
            throw new InvalidArgumentException('El archivo contiene caracteres de control no permitidos.');
        }

        return $value;
    }

    private static function inspect(string $path, int $maxRows, int $maxColumns, int $maxSheets): void
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            throw new InvalidArgumentException('El archivo no es un XLSX válido.');
        }
        try {
            if ($zip->numFiles < 1 || $zip->numFiles > self::MAX_ENTRIES) {
                throw new InvalidArgumentException('El libro no contiene partes válidas o contiene demasiadas partes.');
            }
            $names = [];
            $total = 0;
            $sheets = 0;
            $workbook = false;
            foreach (range(0, $zip->numFiles - 1) as $index) {
                $stat = $zip->statIndex($index);
                if ($stat === false) {
                    throw new InvalidArgumentException('El archivo ZIP está dañado.');
                }
                $name = $stat['name'];
                $key = strtolower($name);
                if (isset($names[$key]) || preg_match('~(^/|\\\\|(^|/)\.{1,2}(/|$)|^[a-z]:|[\x00-\x1F])~i', $name)) {
                    throw new InvalidArgumentException('El libro contiene rutas o partes duplicadas no válidas.');
                }
                $names[$key] = true;
                if (($stat['encryption_method'] ?? 0) !== 0) {
                    throw new InvalidArgumentException('No se permiten libros cifrados.');
                }
                $total += $stat['size'];
                if ($total > self::MAX_BYTES || $stat['size'] > self::MAX_PART_BYTES) {
                    throw new InvalidArgumentException('El archivo descomprimido supera el límite permitido.');
                }
                if (preg_match('~(^|/)(externalLinks|embeddings|activeX|customUI)(/|$)|vbaProject|\.bin$~i', $name)) {
                    throw new InvalidArgumentException('No se permiten macros, objetos incrustados ni referencias externas de datos.');
                }
                if (str_ends_with($name, '/')) {
                    continue;
                }
                if (! preg_match('/\.(xml|rels)$/i', $name)) {
                    continue;
                }
                $xml = $zip->getFromIndex($index, self::MAX_PART_BYTES + 1);
                if ($xml === false || strlen($xml) > self::MAX_PART_BYTES || strlen($xml) !== $stat['size']) {
                    throw new InvalidArgumentException('Una parte del libro está dañada o es demasiado grande.');
                }
                if ($key === 'xl/workbook.xml') {
                    $workbook = true;
                }
                $worksheet = (bool) preg_match('~^xl/worksheets/[^/]+\.xml$~i', $name);
                if ($worksheet && ++$sheets > $maxSheets) {
                    throw new InvalidArgumentException('El libro contiene demasiadas hojas.');
                }
                self::inspectXml($xml, $worksheet, $maxRows, $maxColumns);
            }
            if (! $workbook || ! $sheets || ! isset($names['[content_types].xml'], $names['_rels/.rels'])) {
                throw new InvalidArgumentException('La estructura del libro XLSX no es válida.');
            }
        } finally {
            $zip->close();
        }
    }

    private static function inspectXml(string $xml, bool $worksheet, int $maxRows, int $maxColumns): void
    {
        if (! mb_check_encoding($xml, 'UTF-8') || str_contains($xml, "\0") || preg_match('/<!\s*(DOCTYPE|ENTITY)\b/i', $xml)) {
            throw new InvalidArgumentException('No se permiten entidades ni declaraciones DTD en el libro.');
        }
        $previous = libxml_use_internal_errors(true);
        $reader = new XMLReader;
        $cells = [];
        $nodes = 0;
        try {
            if (! $reader->XML($xml, null, LIBXML_NONET | LIBXML_COMPACT)) {
                throw new InvalidArgumentException('El libro contiene XML no válido.');
            }
            $reader->setParserProperty(XMLReader::LOADDTD, false);
            $reader->setParserProperty(XMLReader::SUBST_ENTITIES, false);
            while ($reader->read()) {
                if (++$nodes > 200_000 || $reader->depth > 32) {
                    throw new InvalidArgumentException('La estructura XML del libro es demasiado compleja.');
                }
                if ($reader->nodeType === XMLReader::DOC_TYPE || $reader->nodeType === XMLReader::ENTITY_REF) {
                    throw new InvalidArgumentException('No se permiten entidades XML.');
                }
                if ($reader->nodeType !== XMLReader::ELEMENT) {
                    continue;
                }
                $element = $reader->localName;
                if ($element === 'Relationship') {
                    $type = (string) $reader->getAttribute('Type');
                    $target = (string) $reader->getAttribute('Target');
                    $external = strcasecmp((string) $reader->getAttribute('TargetMode'), 'External') === 0;
                    if (($external && (! str_ends_with($type, '/hyperlink') || ! in_array(strtolower((string) parse_url($target, PHP_URL_SCHEME)), ['https', 'http', 'mailto'], true)))
                        || (! $external && preg_match('~^[a-z][a-z0-9+.-]*:|\\\\|[\x00-\x1F]~i', $target))) {
                        throw new InvalidArgumentException('No se permiten vínculos externos a datos o recursos.');
                    }
                }
                if ($element === 'Override' || $element === 'Default') {
                    $contentType = strtolower((string) $reader->getAttribute('ContentType'));
                    if (preg_match('/macroenabled|vbaproject|activex|oleobject/', $contentType)) {
                        throw new InvalidArgumentException('No se permiten macros ni objetos ejecutables.');
                    }
                }
                if (! $worksheet) {
                    continue;
                }
                if ($element === 'f') {
                    throw new InvalidArgumentException('No se permiten fórmulas en ninguna hoja.');
                }
                if ($element === 'row' && (int) $reader->getAttribute('r') > $maxRows) {
                    throw new InvalidArgumentException('El archivo supera el límite de filas.');
                }
                if ($element === 'dimension') {
                    foreach (explode(':', (string) $reader->getAttribute('ref')) as $reference) {
                        self::coordinate($reference, $maxRows, $maxColumns);
                    }
                }
                if ($element === 'c') {
                    $reference = (string) $reader->getAttribute('r');
                    self::coordinate($reference, $maxRows, $maxColumns);
                    if (isset($cells[$reference])) {
                        throw new InvalidArgumentException('El archivo contiene celdas duplicadas.');
                    }
                    $cells[$reference] = true;
                    if (count($cells) > $maxRows * $maxColumns) {
                        throw new InvalidArgumentException('El archivo contiene demasiadas celdas.');
                    }
                }
            }
            if (libxml_get_errors()) {
                throw new InvalidArgumentException('El libro contiene XML no válido.');
            }
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private static function coordinate(string $reference, int $maxRows, int $maxColumns): void
    {
        if (! preg_match('/^([A-Z]{1,3})([1-9][0-9]{0,6})$/D', $reference, $parts)
            || (int) $parts[2] > $maxRows || Coordinate::columnIndexFromString($parts[1]) > $maxColumns) {
            throw new InvalidArgumentException('El archivo contiene celdas fuera del rango permitido.');
        }
    }
}
