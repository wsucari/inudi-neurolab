import fs from "node:fs";
import zlib from "node:zlib";
import { volume, sameGrid } from "./resources/js/neurolab/atlas331-parser.mjs";

const dir = "public/neurolab/atlas331/data/";

function load(name) {
    const raw = zlib.gunzipSync(fs.readFileSync(dir + name));

    return volume(
        raw.buffer.slice(
            raw.byteOffset,
            raw.byteOffset + raw.byteLength
        )
    );
}

const t1 = load("T1.mgz");
const seg = load("aparc.a2009s+aseg.mgz");

console.log("\n=== DIAGNOSTICO ATLAS 33.1 ===\n");

console.log("RESONANCIA T1");
console.log("Dimensiones:", t1.w, t1.h, t1.z);
console.log("Espaciado:", t1.spacing);
console.log("Cabecera espacial:", t1.affine);

console.log("\nSEGMENTACION");
console.log("Dimensiones:", seg.w, seg.h, seg.z);
console.log("Espaciado:", seg.spacing);
console.log("Cabecera espacial:", seg.affine);

console.log("\nDIFERENCIAS ESPACIALES");

console.table(
    t1.affine.map((v, i) => ({
        parametro: i,
        T1: v,
        segmentacion: seg.affine[i],
        diferencia: Math.abs(v - seg.affine[i])
    }))
);

console.log(
    "Diferencia maxima:",
    Math.max(
        ...t1.affine.map(
            (v, i) => Math.abs(v - seg.affine[i])
        )
    )
);

console.log("Cuadricula coincidente:", sameGrid(t1, seg));

console.log("\n=== FIN DEL DIAGNOSTICO ===");
