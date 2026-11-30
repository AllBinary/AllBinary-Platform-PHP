<?php
// Generated Code Do Not Modify
namespace org\allbinary\content;

class CommandUriAction extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $hashtable = null;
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
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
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
        $this->hashtable->put_2($command, $url);
    }
    public function process_1($command) {
        try {
        } catch (\Throwable $jxN71005) {
            $jcN71005 = \JR::caught($jxN71005);
            if (($jcN71005 instanceof \java\lang\Exception)) {
                $e = $jcN71005;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            } else {
                throw $jxN71005;
            }
        }
    }
    public function getIntent_1($command) {
        $url = $this->hashtable->get_1($command);
        return $this->intent;
    }
}

\org\allbinary\content\CommandUriAction::jclinit();

