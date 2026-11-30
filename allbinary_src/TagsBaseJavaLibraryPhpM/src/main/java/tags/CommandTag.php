<?php
// Generated Code Do Not Modify
namespace tags;

class CommandTag extends \tags\CustomTagSupport {
    public $tagStrings = null;
    public $command = null;
    public static $jci_CommandTag = false;

    public static function jclinit() {
        if (self::$jci_CommandTag) {
            return;
        }
        self::$jci_CommandTag = true;
    }

    public function initFields_CommandTag() {
        $this->tagStrings = \tags\TagStrings::getInstance_0();
        return $this;
    }
    public function jinit_CommandTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_CommandTag();
        return $this;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function getCommand_0() {
        return $this->command;
    }
}

\tags\CommandTag::jclinit();

