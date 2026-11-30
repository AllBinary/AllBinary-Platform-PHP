<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class PolygonRasterizer extends \java\lang\Object_ {
    public static $jci_PolygonRasterizer = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PolygonRasterizer) {
            return;
        }
        self::$jci_PolygonRasterizer = true;
        self::$instance = (new \org\allbinary\animation\PolygonRasterizer())->jinit_PolygonRasterizer_0();
    }

    public function initFields_PolygonRasterizer() {
        return $this;
    }

    public function jinit_PolygonRasterizer_0() {
        $this->jinit_Object_0();
        $this->initFields_PolygonRasterizer();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getPixelBuffer_6($svgPath, $pathX, $pathY, $pixelBuffer, $width, $height) {
        $pointCount = \org\allbinary\animation\PathParser::parsePath_4($svgPath, $pathX, $pathY, \count($pathX));
        $i = 0;
        for (; ($i < \count($pixelBuffer)); $i = \JR::i32($i + 1)) {
            $pixelBuffer[$i] = \JR::i32(0xFFFFFFFF);
        }
        \org\allbinary\animation\PolygonRasterizer::getInstance_0()->fillPolygon_7($pathX, $pathY, $pointCount, $pixelBuffer, $width, $height, \JR::i32(0xFFFF00FF));
        return $pixelBuffer;
    }
    public function fillPolygon_7($polyX, $polyY, $numPoints, $buffer, $width, $height, $colorRGB) {
        if (($numPoints < 3)) {
            return;
        }
        $fixedPoint = \org\allbinary\animation\FixedPoint::getInstance_0();
        $x = \JR::newArray($numPoints, 0);
        $y = \JR::newArray($numPoints, 0);
        $minY = $height;
        $maxY = 0;
        $i = 0;
        for (; ($i < $numPoints); $i = \JR::i32($i + 1)) {
            $x[$i] = $fixedPoint->toInt_1($polyX[$i]);
            $y[$i] = $fixedPoint->toInt_1($polyY[$i]);
            if (($y[$i] < $minY)) {
                $minY = $y[$i];
            }
            if (($y[$i] > $maxY)) {
                $maxY = $y[$i];
            }
        }
        if (($minY < 0)) {
            $minY = 0;
        }
        if (($maxY >= $height)) {
            $maxY = \JR::i32($height - 1);
        }
        $scanlineX = \JR::newArray($numPoints, 0);
        $scanY = $minY;
        for (; ($scanY <= $maxY); $scanY = \JR::i32($scanY + 1)) {
            $intersectCount = 0;
            $i = 0;
            for (; ($i < $numPoints); $i = \JR::i32($i + 1)) {
                $next = \JR::irem((\JR::i32($i + 1)), $numPoints);
                $x1 = $x[$i];
                $y1 = $y[$i];
                $x2 = $x[$next];
                $y2 = $y[$next];
                if ((((($y1 < $scanY) && ($y2 >= $scanY))) || ((($y2 < $scanY) && ($y1 >= $scanY))))) {
                    if (($y2 != $y1)) {
                        $interX = \JR::i32($x1 + \JR::idiv(\JR::i32((\JR::i32($scanY - $y1)) * (\JR::i32($x2 - $x1))), (\JR::i32($y2 - $y1))));
                        $scanlineX[\JR::postInc($intersectCount, +1, 'INT')] = $interX;
                    }
                }
            }
            $i = 0;
            for (; ($i < \JR::i32($intersectCount - 1)); $i = \JR::i32($i + 1)) {
                $j = \JR::i32($i + 1);
                for (; ($j < $intersectCount); $j = \JR::i32($j + 1)) {
                    if (($scanlineX[$i] > $scanlineX[$j])) {
                        $temp = $scanlineX[$i];
                        $scanlineX[$i] = $scanlineX[$j];
                        $scanlineX[$j] = $temp;
                    }
                }
            }
            $i = 0;
            for (; ($i < $intersectCount); $i = \JR::i32($i + 2)) {
                if ((\JR::i32($i + 1) >= $intersectCount)) {
                    break;
                }
                $startX = $scanlineX[$i];
                $endX = $scanlineX[\JR::i32($i + 1)];
                if (($startX < 0)) {
                    $startX = 0;
                }
                if (($endX >= $width)) {
                    $endX = \JR::i32($width - 1);
                }
                $rowOffset = \JR::i32($scanY * $width);
                $pixelX = $startX;
                for (; ($pixelX <= $endX); $pixelX = \JR::i32($pixelX + 1)) {
                    $buffer[\JR::i32($rowOffset + $pixelX)] = $colorRGB;
                }
            }
        }
    }
    public function main_1($args) {
        $width = 100;
        $height = 100;
        $pathX = \JR::newArray(200, 0);
        $pathY = \JR::newArray(200, 0);
        $pixelBuffer = \JR::newArray(\JR::i32($width * $height), 0);
        $svgPath = 'M 32.139812,81.554575 14.450128,74.294372 V 50.000034 25.705697 l 17.73231,-7.268329 C 41.935209,14.439788 49.953112,11.168898 50,11.168723 c 0.04689,-1.74e-4 8.064791,3.270238 17.817562,7.267583 l 17.73231,7.267899 V 50 74.295795 l -17.73231,7.2679 c -9.752771,3.997344 -17.789855,7.264116 -17.860188,7.259492 -0.07033,-0.0046 -8.088235,-3.275499 -17.817562,-7.268612 z';
        \org\allbinary\animation\PolygonRasterizer::getInstance_0()->getPixelBuffer_6($svgPath, $pathX, $pathY, $pixelBuffer, $width, $height);
    }
}

\org\allbinary\animation\PolygonRasterizer::jclinit();

