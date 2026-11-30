<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class GameConfigurationTextInput extends \java\lang\Object_ {
    public $label = null;
    public $text = null;
    public static $jci_GameConfigurationTextInput = false;
    public static $hashtable = null;
    public static $SIMULATOR_IP = null;
    public static $SIMULATOR_PORT = null;

    public static function jclinit() {
        if (self::$jci_GameConfigurationTextInput) {
            return;
        }
        self::$jci_GameConfigurationTextInput = true;
        self::$hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        self::$SIMULATOR_IP = (new \org\allbinary\game\configuration\GameConfigurationTextInput())->jinit_GameConfigurationTextInput_2('IP: ', '192.168.1.3');
        self::$SIMULATOR_PORT = (new \org\allbinary\game\configuration\GameConfigurationTextInput())->jinit_GameConfigurationTextInput_2('Port: ', '8010');
    }

    public function initFields_GameConfigurationTextInput() {
        $this->label = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->text = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_GameConfigurationTextInput_2($label, $text) {
        $this->jinit_Object_0();
        $this->initFields_GameConfigurationTextInput();
        $this->setText_1($text);
        $this->setLabel_1($label);
        self::$hashtable->put_2($this->getLabel_0(), $this);
        return $this;
    }
    public static function update_1($textField) {
        $anyType = $textField->getLabel_0();
        $gameConfigurationTextInput = self::$hashtable->get_1($anyType);
        $gameConfigurationTextInput->setText_1($textField->getString_0());
    }
    public function setText_1($text) {
        $this->text = $text;
    }
    public function getText_0() {
        return $this->text;
    }
    public function setLabel_1($label) {
        $this->label = $label;
    }
    public function getLabel_0() {
        return $this->label;
    }
    public static function getHashtable_0() {
        return self::$hashtable;
    }
}

\org\allbinary\game\configuration\GameConfigurationTextInput::jclinit();

