<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class PathParser extends \java\lang\Object_ {
    public static $jci_PathParser = false;

    public static function jclinit() {
        if (self::$jci_PathParser) {
            return;
        }
        self::$jci_PathParser = true;
    }

    public function initFields_PathParser() {
        return $this;
    }

    public function jinit_PathParser_0() {
        $this->jinit_Object_0();
        $this->initFields_PathParser();
        return $this;
    }
    public static function tokenize_1($d) {
        $tokens = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $sb = (new \java\lang\StringBuffer())->jinit_StringBuffer_0();
        $i = 0;
        for (; ($i < \JS::length_0($d)); $i = \JR::i32($i + 1)) {
            $c = \JS::charAt_1($d, $i);
            if (((((($c == 32) || ($c == 44)) || ($c == 9)) || ($c == 10)) || ($c == 13))) {
                if (($sb->length_0() > 0)) {
                    \JA::add_1($tokens, $sb->toString_0());
                    $sb->setLength_1(0);
                }
            } else if ((((((((((($c == 77) || ($c == 109)) || ($c == 76)) || ($c == 108)) || ($c == 86)) || ($c == 118)) || ($c == 67)) || ($c == 99)) || ($c == 90)) || ($c == 122))) {
                if (($sb->length_0() > 0)) {
                    \JA::add_1($tokens, $sb->toString_0());
                    $sb->setLength_1(0);
                }
                \JA::add_1($tokens, \java\lang\String_::valueOf_1($c));
            } else {
                $sb->append_1($c);
            }
        }
        if (($sb->length_0() > 0)) {
            \JA::add_1($tokens, $sb->toString_0());
        }
        $res = \JR::newArray(\JA::size_0($tokens), null);
        \JA::toArrayType_1($tokens, $res);
        return $res;
    }
    public static function parsePath_4($d, $outX, $outY, $maxPoints) {
        $tokens = self::tokenize_1($d);
        $count = \JR::arr([0]);
        $fixedPoint = \org\allbinary\animation\FixedPoint::getInstance_0();
        $curX = 0;
        $curY = 0;
        $startX = 0;
        $startY = 0;
        $idx = 0;
        while (($idx < \count($tokens))) {
            $tok = $tokens[\JR::postInc($idx, +1, 'INT')];
            $cmd = \JS::charAt_1($tok, 0);
            if ((($cmd == 77) || ($cmd == 109))) {
                $x = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                $y = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                if (($cmd == 109)) {
                    $x = \JR::i32($x + $curX);
                    $y = \JR::i32($y + $curY);
                }
                $curX = $x;
                $curY = $y;
                $startX = $x;
                $startY = $y;
                $outX[$count[0]] = $curX;
                $outY[$count[0]] = $curY;
                $count[0] = \JR::i32($count[0] + 1);
            } else if ((($cmd == 76) || ($cmd == 108))) {
                $x = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                $y = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                if (($cmd == 108)) {
                    $x = \JR::i32($x + $curX);
                    $y = \JR::i32($y + $curY);
                }
                $curX = $x;
                $curY = $y;
                $outX[$count[0]] = $curX;
                $outY[$count[0]] = $curY;
                $count[0] = \JR::i32($count[0] + 1);
            } else if ((($cmd == 86) || ($cmd == 118))) {
                $y = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                if (($cmd == 118)) {
                    $y = \JR::i32($y + $curY);
                }
                $curY = $y;
                $outX[$count[0]] = $curX;
                $outY[$count[0]] = $curY;
                $count[0] = \JR::i32($count[0] + 1);
            } else if ((($cmd == 67) || ($cmd == 99))) {
                $x1 = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                $y1 = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                $x2 = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                $y2 = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                $x3 = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                $y3 = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                if (($cmd == 99)) {
                    $x1 = \JR::i32($x1 + $curX);
                    $y1 = \JR::i32($y1 + $curY);
                    $x2 = \JR::i32($x2 + $curX);
                    $y2 = \JR::i32($y2 + $curY);
                    $x3 = \JR::i32($x3 + $curX);
                    $y3 = \JR::i32($y3 + $curY);
                }
                \org\allbinary\animation\PGUtil::getInstance_0()->flattenCubicBezier_12($curX, $curY, $x1, $y1, $x2, $y2, $x3, $y3, $outX, $outY, $count, $maxPoints);
                $curX = $x3;
                $curY = $y3;
            } else if ((($cmd == 90) || ($cmd == 122))) {
                $curX = $startX;
                $curY = $startY;
                $outX[$count[0]] = $curX;
                $outY[$count[0]] = $curY;
                $count[0] = \JR::i32($count[0] + 1);
            }
            while ((($idx < \count($tokens)) && (!self::isCommand_1($tokens[$idx])))) {
                if ((((($cmd == 77) || ($cmd == 109)) || ($cmd == 76)) || ($cmd == 108))) {
                    $x = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                    $y = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                    if ((($cmd == 109) || ($cmd == 108))) {
                        $x = \JR::i32($x + $curX);
                        $y = \JR::i32($y + $curY);
                    }
                    $curX = $x;
                    $curY = $y;
                    $outX[$count[0]] = $curX;
                    $outY[$count[0]] = $curY;
                    $count[0] = \JR::i32($count[0] + 1);
                } else if ((($cmd == 86) || ($cmd == 118))) {
                    $y = $fixedPoint->toFixed_1(\java\lang\Double::parseDouble_1($tokens[\JR::postInc($idx, +1, 'INT')]));
                    if (($cmd == 118)) {
                        $y = \JR::i32($y + $curY);
                    }
                    $curY = $y;
                    $outX[$count[0]] = $curX;
                    $outY[$count[0]] = $curY;
                    $count[0] = \JR::i32($count[0] + 1);
                }
            }
        }
        return $count[0];
    }
    public static function isCommand_1($tok) {
        $c = \JS::charAt_1($tok, 0);
        return (\JS::indexOf_1('MmLlVvCcZz', $c) >= 0);
    }
}

\org\allbinary\animation\PathParser::jclinit();

