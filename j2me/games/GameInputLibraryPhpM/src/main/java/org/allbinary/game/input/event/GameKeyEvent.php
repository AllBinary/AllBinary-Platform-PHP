<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class GameKeyEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $sourceId = 0;
    public $repeated = false;
    public $key = 0;
    public $gameActionKey = 0;
    public $originalKey = 0;
    public static $jci_GameKeyEvent = false;
    public static $NONE = null;

    public static function jclinit() {
        if (self::$jci_GameKeyEvent) {
            return;
        }
        self::$jci_GameKeyEvent = true;
        self::$NONE = (new \org\allbinary\game\input\event\GameKeyEvent())->jinit_GameKeyEvent_6(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT, -1, -1, -1, -1, false);
    }

    public function initFields_GameKeyEvent() {
        return $this;
    }
    public static function createEvent_3($anyType, $sourceId, $key) {
        return (new \org\allbinary\game\input\event\GameKeyEvent())->jinit_GameKeyEvent_6($anyType, $sourceId, 0, 0, $key, false);
    }
    public function jinit_GameKeyEvent_6($anyType, $sourceId, $originalKey, $gameActionKey, $key, $repeated) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_GameKeyEvent();
        $this->sourceId = $sourceId;
        $this->setOriginalKey_1($originalKey);
        $this->key = $key;
        $this->setGameActionKey_1($gameActionKey);
        $this->setRepeatEvents_1($repeated);
        return $this;
    }
    public function init_1($anyType) {
        $this->setSource_1($anyType);
    }
    public function setRepeatEvents_1($repeated) {
        $this->repeated = $repeated;
    }
    public function hasRepeatEvents_0() {
        return $this->repeated;
    }
    public function getKey_0() {
        return $this->key;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1("\nKey: ");
        $stringBuffer->appendint_1($this->getKey_0());
        return $stringBuffer->toString_0();
    }
    public function getOriginalKey_0() {
        return $this->originalKey;
    }
    public function setOriginalKey_1($originalKey) {
        $this->originalKey = $originalKey;
    }
    public function getGameActionKey_0() {
        return $this->gameActionKey;
    }
    public function setGameActionKey_1($gameActionKey) {
        $this->gameActionKey = $gameActionKey;
    }
    public function getSourceId_0() {
        return $this->sourceId;
    }
}

\org\allbinary\game\input\event\GameKeyEvent::jclinit();

