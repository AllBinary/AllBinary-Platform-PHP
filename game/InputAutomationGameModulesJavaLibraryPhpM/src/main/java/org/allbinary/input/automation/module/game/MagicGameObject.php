<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\game;

class MagicGameObject extends \org\allbinary\input\automation\module\game\MeteredGameObject implements \org\allbinary\input\automation\module\game\MagicGameObjectInterface {
    public $MP_LABEL = null;
    public static $jci_MagicGameObject = false;

    public static function jclinit() {
        if (self::$jci_MagicGameObject) {
            return;
        }
        self::$jci_MagicGameObject = true;
    }

    public function initFields_MagicGameObject() {
        $this->MP_LABEL = 'MP:';
        return $this;
    }
    public function jinit_MagicGameObject_4($bufferedImage, $minX, $maxX, $y) {
        $this->jinit_MeteredGameObject_4($bufferedImage, $minX, $maxX, $y);
        $this->initFields_MagicGameObject();
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1($this->MP_LABEL);
        $stringBuffer->append_1(parent::toString_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\automation\module\game\MagicGameObject::jclinit();

