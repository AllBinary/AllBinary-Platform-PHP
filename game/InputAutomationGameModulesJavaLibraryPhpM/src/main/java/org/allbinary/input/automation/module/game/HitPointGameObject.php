<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\game;

class HitPointGameObject extends \org\allbinary\input\automation\module\game\MeteredGameObject implements \org\allbinary\input\automation\module\game\HitPointGameObjectInterface {
    public $damaged = false;
    public $closeDeath = false;
    public $HP_LABEL = null;
    public $IS_DAMAGED_LABEL = null;
    public $IS_CLOSE_DEATH_LABEL = null;
    public static $jci_HitPointGameObject = false;

    public static function jclinit() {
        if (self::$jci_HitPointGameObject) {
            return;
        }
        self::$jci_HitPointGameObject = true;
    }

    public function initFields_HitPointGameObject() {
        $this->damaged = false;
        $this->closeDeath = false;
        $this->HP_LABEL = 'HP: ';
        $this->IS_DAMAGED_LABEL = 'isDamaged: ';
        $this->IS_CLOSE_DEATH_LABEL = 'isCloseDeath: ';
        return $this;
    }
    public function jinit_HitPointGameObject_4($bufferedImage, $minX, $maxX, $y) {
        $this->jinit_MeteredGameObject_4($bufferedImage, $minX, $maxX, $y);
        $this->initFields_HitPointGameObject();
        if ((\JV::doubleValue_0($this->getRatios_0()[\JR::i32(\count($bufferedImage) - 1)]) < ((float) (\JR::f32(1.0))))) {
            $this->setDamaged_1(true);
        } else {
            $this->setDamaged_1(false);
        }
        if ((\JV::doubleValue_0($this->getRatios_0()[\JR::i32(\count($bufferedImage) - 1)]) > ((float) (\JR::f32(0.25))))) {
            $this->closeDeath = false;
        } else {
            $this->closeDeath = true;
        }
        return $this;
    }
    public function isMoreThan_1($aFloat) {
        if ((\JV::doubleValue_0($this->getRatios_0()[\JR::i32(\count($this->getRatios_0()) - 1)]) > ((float) ($aFloat)))) {
            return true;
        } else {
            return false;
        }
    }
    public function isCloseDeath_0() {
        return $this->closeDeath;
    }
    public function setCloseDeath_1($closeDeath) {
        $this->closeDeath = $closeDeath;
    }
    public function isDamaged_0() {
        return $this->damaged;
    }
    public function setDamaged_1($damaged) {
        $this->damaged = $damaged;
    }
    public function toString_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->HP_LABEL);
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1($this->IS_DAMAGED_LABEL);
        $stringBuffer->appendboolean_1($this->isDamaged_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1($this->IS_CLOSE_DEATH_LABEL);
        $stringBuffer->appendboolean_1($this->isCloseDeath_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\automation\module\game\HitPointGameObject::jclinit();

