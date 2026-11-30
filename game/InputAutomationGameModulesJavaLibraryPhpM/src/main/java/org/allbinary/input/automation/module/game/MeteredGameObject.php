<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\game;

class MeteredGameObject extends \java\lang\Object_ implements \org\allbinary\input\automation\module\game\MeteredGameObjectInterface {
    public $ratios = null;
    public $good = false;
    public $dropping = false;
    public $minX = null;
    public $maxX = null;
    public $y = null;
    public $size = null;
    public $RATIOS_LABEL = null;
    public $IS_GOOD_LABEL = null;
    public $IS_DROPPPING_LABEL = null;
    public static $jci_MeteredGameObject = false;

    public static function jclinit() {
        if (self::$jci_MeteredGameObject) {
            return;
        }
        self::$jci_MeteredGameObject = true;
    }

    public function initFields_MeteredGameObject() {
        $this->good = false;
        $this->dropping = false;
        $this->RATIOS_LABEL = 'Ratios: ';
        $this->IS_GOOD_LABEL = 'isGood: ';
        $this->IS_DROPPPING_LABEL = 'isDropping: ';
        return $this;
    }
    public function jinit_MeteredGameObject_4($bufferedImage, $minX, $maxX, $y) {
        $this->jinit_Object_0();
        $this->initFields_MeteredGameObject();
        $this->setRatios_1(\JR::newArray(\count($bufferedImage), null));
        $this->setMinX_1($minX);
        $this->setMaxX_1($maxX);
        $this->setY_1($y);
        $this->setSize_1(\JR::arith('MINUS', $maxX, $minX));
        $index = 0;
        for (; ($index < \count($bufferedImage)); $index = \JR::i32($index + 1)) {
            $nominator = \org\allbinary\input\automation\module\game\GraphicsAnalysisUtil::getNominator_4($bufferedImage[$index], $this->getMinX_0(), $this->getMaxX_0(), $this->getY_0());
            $this->getRatios_0()[$index] = \JR::box('Double', \JR::ddiv($nominator, $this->getSize_0()));
        }
        if ((\JV::doubleValue_0($this->getRatios_0()[\JR::i32(\count($bufferedImage) - 1)]) > ((float) (\JR::f32(0.93))))) {
            $this->setGood_1(true);
        } else {
            $this->setGood_1(false);
        }
        if ((\JV::doubleValue_0($this->getRatios_0()[\JR::i32(\count($bufferedImage) - 1)]) < \JV::doubleValue_0($this->getRatios_0()[0]))) {
            $this->setDropping_1(true);
        } else {
            $this->setDropping_1(false);
        }
        return $this;
    }
    public function isGood_0() {
        return $this->good;
    }
    public function setGood_1($good) {
        $this->good = $good;
    }
    public function isDropping_0() {
        return $this->dropping;
    }
    public function setDropping_1($dropping) {
        $this->dropping = $dropping;
    }
    public function getRatios_0() {
        return $this->ratios;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1($this->RATIOS_LABEL);
        $index = 0;
        for (; ($index < \count($this->getRatios_0())); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1(\JV::toString_0($this->getRatios_0()[$index]));
            if (($index < \JR::i32(\count($this->getRatios_0()) - 1))) {
                $stringBuffer->append_1($commonSeps->COMMA_SEP);
            }
        }
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1($this->IS_GOOD_LABEL);
        $stringBuffer->appendboolean_1($this->isGood_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1($this->IS_DROPPPING_LABEL);
        $stringBuffer->appendboolean_1($this->isDropping_0());
        return $stringBuffer->toString_0();
    }
    public function setRatios_1($ratios) {
        $this->ratios = $ratios;
    }
    public function getMinX_0() {
        return $this->minX;
    }
    public function setMinX_1($minX) {
        $this->minX = $minX;
    }
    public function getMaxX_0() {
        return $this->maxX;
    }
    public function setMaxX_1($maxX) {
        $this->maxX = $maxX;
    }
    public function getY_0() {
        return $this->y;
    }
    public function setY_1($y) {
        $this->y = $y;
    }
    public function getSize_0() {
        return $this->size;
    }
    public function setSize_1($size) {
        $this->size = $size;
    }
}

\org\allbinary\input\automation\module\game\MeteredGameObject::jclinit();

