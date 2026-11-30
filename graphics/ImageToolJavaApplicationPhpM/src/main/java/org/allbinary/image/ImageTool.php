<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ImageTool extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ImageTool = false;

    public static function jclinit() {
        if (self::$jci_ImageTool) {
            return;
        }
        self::$jci_ImageTool = true;
    }

    public function initFields_ImageTool() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ImageTool_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageTool();
        return $this;
    }
    public static function main_1($args) {
        \java\awt\EventQueue::invokeLater_1((new \org\allbinary\image\ImageTool_ImageTool_Anon_main_1())->jinit_ImageTool_ImageTool_Anon_main_1_0());
    }
}

class ImageTool_ImageTool_Anon_main_1 extends \org\allbinary\thread\ARunnable {
    public static $jci_ImageTool_ImageTool_Anon_main_1 = false;

    public static function jclinit() {
        if (self::$jci_ImageTool_ImageTool_Anon_main_1) {
            return;
        }
        self::$jci_ImageTool_ImageTool_Anon_main_1 = true;
    }

    public function initFields_ImageTool_ImageTool_Anon_main_1() {
        return $this;
    }
        public function jinit_ImageTool_ImageTool_Anon_main_1_0() {
            $this->jinit_ARunnable_0();
            $this->initFields_ImageTool_ImageTool_Anon_main_1();
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            try {
                $logUtil->putF_3($commonStrings->START, $this, $commonStrings->RUN);
                (new \org\allbinary\image\gui\ImageToolJFrame())->jinit_ImageToolJFrame_0()->setVisible_1(true);
            } catch (\Throwable $jxN68199) {
                $jcN68199 = \JR::caught($jxN68199);
                if (($jcN68199 instanceof \java\lang\Exception)) {
                    $e = $jcN68199;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN68199;
                }
            }
        }
}

\org\allbinary\image\ImageTool::jclinit();
\org\allbinary\image\ImageTool_ImageTool_Anon_main_1::jclinit();

