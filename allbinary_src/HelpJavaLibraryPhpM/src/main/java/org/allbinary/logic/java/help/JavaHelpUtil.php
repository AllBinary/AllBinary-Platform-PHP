<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\help;

class JavaHelpUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $point = null;
    public $dimension = null;
    public $contextSensitiveHelpActionEvent = null;
    public $commonStrings = null;
    public static $jci_JavaHelpUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_JavaHelpUtil) {
            return;
        }
        self::$jci_JavaHelpUtil = true;
        self::$instance = (new \org\allbinary\logic\java\help\JavaHelpUtil())->jinit_JavaHelpUtil_0();
    }

    public function initFields_JavaHelpUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->point = (new \org\allbinary\logic\java\help\Point())->jinit_Point_2(0, 0);
        $this->dimension = (new \org\allbinary\logic\java\help\Dimension())->jinit_Dimension_2(640, 480);
        $this->contextSensitiveHelpActionEvent = (new \java\awt\event\ActionEvent())->jinit_ActionEvent_3((new \org\allbinary\logic\java\help\JLabel())->jinit_JLabel_0(), \java\awt\event\ActionEvent::$ACTION_FIRST, null);
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_JavaHelpUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_JavaHelpUtil();
        return $this;
    }
    public function getHelpSet_1_String($filePath) {
        try {
            $helpSetURI = (new \java\io\File())->jinit_File_1($filePath)->toURI_0();
            $helpSetURL = $helpSetURI->toURL_0();
            return $this->getHelpSet_1($helpSetURL);
        } catch (\Throwable $jxN69024) {
            $jcN69024 = \JR::caught($jxN69024);
            if (($jcN69024 instanceof \java\lang\Exception)) {
                $e = $jcN69024;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this->getInstance_0(), 'set', $e);
            return null;
            } else {
                throw $jxN69024;
            }
        }
    }
    public function getHelpSet_1_URL($url) {
        try {
            return (new \javax\help\HelpSet())->jinit_HelpSet_2(null, $url);
        } catch (\Throwable $jxN69316) {
            $jcN69316 = \JR::caught($jxN69316);
            if (($jcN69316 instanceof \java\lang\Exception)) {
                $e = $jcN69316;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this->getInstance_0(), 'set', $e);
            return null;
            } else {
                throw $jxN69316;
            }
        }
    }
    public function show_1($helpSet) {
        try {
            $helpBroker = $helpSet->createHelpBroker_0();
            $helpBroker->setLocation_1($this->point);
            $helpBroker->setSize_1($this->dimension);
            (new \org\allbinary\logic\java\help\CSH_DisplayHelpFromSource())->jinit_CSH_DisplayHelpFromSource_1($helpBroker)->actionPerformed_1($this->contextSensitiveHelpActionEvent);
            $this->logUtil->putF_3('CSH Action', $this->getInstance_0(), 'show');
        } catch (\Throwable $jxN69511) {
            $jcN69511 = \JR::caught($jxN69511);
            if (($jcN69511 instanceof \java\lang\Exception)) {
                $e = $jcN69511;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this->getInstance_0(), 'show', $e);
            } else {
                throw $jxN69511;
            }
        }
    }
    public static function main_1($args) {
        try {
            $javaHelpUtil = \org\allbinary\logic\java\help\JavaHelpUtil::getInstance_0();
            $javaHelpUtil->show_1($javaHelpUtil->getHelpSet_1('G:/mnt/bc/mydev/working/automation/InputAutomationJavaApplication/AllBinaryInputAutomationHelp/AllBinaryInputAutomation.hs'));
        } catch (\Throwable $jxN69866) {
            $jcN69866 = \JR::caught($jxN69866);
            if (($jcN69866 instanceof \java\lang\Exception)) {
                $e = $jcN69866;
            } else {
                throw $jxN69866;
            }
        }
    }
    public function getHelpSet_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->getHelpSet_1_String($a1);
        }
        if (\JR::isA($a1, 'URL')) {
            return $this->getHelpSet_1_URL($a1);
        }
        return $this->getHelpSet_1_String($a1);
    }
}

\org\allbinary\logic\java\help\JavaHelpUtil::jclinit();

