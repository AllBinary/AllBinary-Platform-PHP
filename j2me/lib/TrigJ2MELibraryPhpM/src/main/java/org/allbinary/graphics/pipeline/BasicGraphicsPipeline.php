<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\pipeline;

class BasicGraphicsPipeline extends \java\lang\Object_ {
    public $pointBasicArrayList = null;
    public $noDecimalTrigTable = null;
    public static $jci_BasicGraphicsPipeline = false;

    public static function jclinit() {
        if (self::$jci_BasicGraphicsPipeline) {
            return;
        }
        self::$jci_BasicGraphicsPipeline = true;
    }

    public function initFields_BasicGraphicsPipeline() {
        $this->noDecimalTrigTable = \org\allbinary\math\NoDecimalTrigTable::getInstance_0();
        return $this;
    }
    public function jinit_BasicGraphicsPipeline_1($points) {
        $this->jinit_Object_0();
        $this->initFields_BasicGraphicsPipeline();
        $this->pointBasicArrayList = $points;
        return $this;
    }
    public function setInitMatrix_1($points) {
        $this->pointBasicArrayList = $points;
    }
    public function createMatrix_0() {
    }
    public function translate_2($x, $y) {
        $newBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $this->pointBasicArrayList->size_0();
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $secondPoint = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $secondPoint = $this->pointBasicArrayList->objectArray[$index];
            if (($secondPoint->getX_0() != 1000)) {
                $newBasicArrayList->add_1($pointFactory->createXY_2(\JR::i32($secondPoint->getX_0() + $x), \JR::i32($secondPoint->getY_0() + $y)));
            } else {
                $newBasicArrayList->add_1($secondPoint);
            }
        }
        $this->pointBasicArrayList = $newBasicArrayList;
    }
    public function rotateToAngle_1($angle) {
        $this->rotate_1($angle->getValue_0());
    }
    public function rotate_1($angle) {
        $newBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $secondPoint = null;
        $y = 0;
        $secondX = 0;
        $secondY = 0;
        $point = null;
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $size = $this->pointBasicArrayList->size_0();
        $sin = 0;
        $cos = 0;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $secondPoint = $this->pointBasicArrayList->objectArray[$index];
            if (($secondPoint->getX_0() != 1000)) {
                $sin = $this->noDecimalTrigTable->sin_1($angle);
                $cos = $this->noDecimalTrigTable->cos_1($angle);
                $y = \JR::lmul($secondPoint->getY_0(), $sin);
                $secondX = \JR::lsub((\JR::lmul($secondPoint->getX_0(), $cos)), $y);
                $secondY = \JR::ladd((\JR::lmul($secondPoint->getX_0(), $sin)), (\JR::lmul($secondPoint->getY_0(), $cos)));
                $point = $pointFactory->createXY_2(\JR::idiv(\JR::i32($secondX), 10000), \JR::idiv(\JR::i32($secondY), 10000));
                $newBasicArrayList->add_1($point);
            } else {
                $newBasicArrayList->add_1($secondPoint);
            }
        }
        $this->pointBasicArrayList = $newBasicArrayList;
    }
    public function mirror_1($width) {
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $halfWidth = (\JR::shr($width, 1));
        $newBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $secondPoint = null;
        $newX = 0;
        $point = null;
        $size = $this->pointBasicArrayList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $secondPoint = $this->pointBasicArrayList->objectArray[$index];
            if (($secondPoint->getX_0() != 1000)) {
                $newX = 0;
                if (($secondPoint->getX_0() > $halfWidth)) {
                    $newX = \JR::i32($halfWidth - (\JR::i32($secondPoint->getX_0() - $halfWidth)));
                } else {
                    $newX = \JR::i32($halfWidth + (\JR::i32($halfWidth - $secondPoint->getX_0())));
                }
                $point = $pointFactory->createXY_2($newX, $secondPoint->getY_0());
                $newBasicArrayList->add_1($point);
            } else {
                $newBasicArrayList->add_1($secondPoint);
            }
        }
        $this->pointBasicArrayList = $newBasicArrayList;
    }
    public function getMatrix_0() {
        return $this->pointBasicArrayList;
    }
}

\org\allbinary\graphics\pipeline\BasicGraphicsPipeline::jclinit();

