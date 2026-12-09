<?php
namespace App\Services\Neurolab;

final class ResearchStatistics
{
    // Estadisticos muestrales; los valores faltantes se excluyen antes de llamar.
    public static function describe(array $x): array
    {
        $n=count($x); if (!$n) return ['n'=>0,'mean'=>null,'median'=>null,'sd'=>null,'min'=>null,'max'=>null];
        sort($x,SORT_NUMERIC); $m=array_sum($x)/$n;
        $ss=0.0; foreach($x as $v) $ss+=($v-$m)**2;
        return ['n'=>$n,'mean'=>$m,'median'=>$n%2?$x[intdiv($n,2)]:($x[$n/2-1]+$x[$n/2])/2,'sd'=>$n>1?sqrt($ss/($n-1)):null,'min'=>$x[0],'max'=>$x[$n-1]];
    }
    public static function ranks(array $x): array
    {
        asort($x,SORT_NUMERIC); $keys=array_keys($x); $values=array_values($x); $n=count($x); $r=[];
        for($i=0;$i<$n;$i=$j){ $j=$i+1; while($j<$n && $values[$j]==$values[$i]) $j++; for($k=$i;$k<$j;$k++) $r[$keys[$k]]=($i+1+$j)/2.0; }
        ksort($r); return array_values($r);
    }
    public static function pearson(array $x,array $y): ?float
    {
        $n=count($x); if($n<2 || $n!==count($y)) return null;
        $mx=array_sum($x)/$n; $my=array_sum($y)/$n; $xx=$yy=$xy=0.0;
        foreach($x as $i=>$v){$a=$v-$mx;$b=$y[$i]-$my;$xx+=$a*$a;$yy+=$b*$b;$xy+=$a*$b;}
        return $xx>0 && $yy>0 ? max(-1.0,min(1.0,$xy/sqrt($xx*$yy))) : null;
    }
    public static function spearman(array $x,array $y): ?float { return self::pearson(self::ranks($x),self::ranks($y)); }
    // Log-gamma de Lanczos (argumentos positivos) y beta regularizada por fraccion continua.
    private static function lg(float $z): float
    {
        $c=[676.5203681218851,-1259.1392167224028,771.3234287776531,-176.6150291621406,12.507343278686905,-0.13857109526572012,9.984369578019572e-6,1.5056327351493116e-7];
        if($z<0.5) return log(M_PI)-log(sin(M_PI*$z))-self::lg(1-$z);
        $z--; $a=0.99999999999980993; foreach($c as $i=>$v)$a+=$v/($z+$i+1); $t=$z+7.5;
        return 0.5*log(2*M_PI)+($z+0.5)*log($t)-$t+log($a);
    }
    private static function cf(float $a,float $b,float $x): float
    {
        $tiny=1e-300; $floor=static fn($v)=>abs($v)<$tiny?($v<0?-$tiny:$tiny):$v;
        $c=1.0; $d=1/$floor(1-($a+$b)*$x/($a+1)); $h=$d;
        for($m=1;$m<=1000;$m++){
            $m2=2*$m; $aa=$m*($b-$m)*$x/(($a+$m2-1)*($a+$m2));
            $d=1/$floor(1+$aa*$d); $c=$floor(1+$aa/$c); $h*=$d*$c;
            $aa=-($a+$m)*($a+$b+$m)*$x/(($a+$m2)*($a+$m2+1));
            $d=1/$floor(1+$aa*$d); $c=$floor(1+$aa/$c); $delta=$d*$c; $h*=$delta;
            if(abs($delta-1)<3e-14) return $h;
        }
        throw new \RuntimeException('La aproximacion numerica no convergio.');
    }
    private static function beta(float $x,float $a,float $b): float
    {
        if($x<=0)return 0.0; if($x>=1)return 1.0;
        $bt=exp(self::lg($a+$b)-self::lg($a)-self::lg($b)+$a*log($x)+$b*log1p(-$x));
        $p=$x<($a+1)/($a+$b+2)?$bt*self::cf($a,$b,$x)/$a:1-$bt*self::cf($b,$a,1-$x)/$b;
        return max(0.0,min(1.0,$p));
    }
    public static function tP(float $t,float $df): ?float { return $df>0 && is_finite($t)?self::beta($df/($df+$t*$t),$df/2,0.5):null; }
    public static function paired(array $pre,array $post): ?array
    {
        if(count($pre)!==count($post)||count($pre)<2)return null;
        $d=[]; foreach($pre as $i=>$v)$d[]=$post[$i]-$v; $s=self::describe($d);
        if(!$s['sd'])return null;
        $t=$s['mean']/($s['sd']/sqrt($s['n'])); $df=$s['n']-1;
        return ['t'=>$t,'df'=>$df,'p'=>self::tP($t,$df),'difference'=>$s['mean'],'dz'=>$s['mean']/$s['sd']];
    }
    public static function welch(array $a,array $b): ?array
    {
        $x=self::describe($a);$y=self::describe($b);if($x['n']<2||$y['n']<2)return null;
        $u=$x['sd']**2/$x['n'];$v=$y['sd']**2/$y['n'];if($u+$v<=0)return null;
        $df=($u+$v)**2/($u*$u/($x['n']-1)+$v*$v/($y['n']-1));$diff=$x['mean']-$y['mean'];$t=$diff/sqrt($u+$v);
        return ['t'=>$t,'df'=>$df,'p'=>self::tP($t,$df),'difference'=>$diff];
    }
    public static function correlation(array $x,array $y): array
    {
        $r=self::pearson($x,$y);$n=count($x);$p=null;
        if($r!==null && $n>2){$p=abs($r)>=1?0.0:self::tP($r*sqrt(($n-2)/(1-$r*$r)),$n-2);}
        return ['n'=>$n,'pearson'=>$r,'spearman'=>self::spearman($x,$y),'p'=>$p];
    }
}
