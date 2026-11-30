<?php
// Generated Code Do Not Modify
namespace org\allbinary\content;

class CommandUriAction extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_CommandUriAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CommandUriAction) {
            return;
        }
        self::$jci_CommandUriAction = true;
        self::$instance = (new \org\allbinary\content\CommandUriAction())->jinit_CommandUriAction_0();
    }

    public function initFields_CommandUriAction() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_CommandUriAction_0() {
        $this->jinit_Object_0();
        $this->initFields_CommandUriAction();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function add_2($command, $url) {
    }
    public function process_1($command) {
    }
}

\org\allbinary\content\CommandUriAction::jclinit();

