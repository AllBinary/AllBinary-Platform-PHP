<?php
// Generated Code Do Not Modify
namespace org\allbinary\android;

class ToastUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ToastUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ToastUtil) {
            return;
        }
        self::$jci_ToastUtil = true;
        self::$instance = (new \org\allbinary\android\ToastUtil())->jinit_ToastUtil_0();
    }

    public function initFields_ToastUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_ToastUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ToastUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function makeToast_4($view, $context, $message, $time) {
        $view->post_1((new \org\allbinary\android\ToastUtil_MakeToast())->jinit_ToastUtil_MakeToast_3($context, $message, $time));
    }
}

class ToastUtil_MakeToast extends \java\lang\Object_ implements \java\lang\Runnable {
    public $context = null;
    public $string = null;
    public $time = 0;
    public static $jci_ToastUtil_MakeToast = false;

    public static function jclinit() {
        if (self::$jci_ToastUtil_MakeToast) {
            return;
        }
        self::$jci_ToastUtil_MakeToast = true;
    }

    public function initFields_ToastUtil_MakeToast() {
        return $this;
    }
        public function jinit_ToastUtil_MakeToast_3($context, $string, $time) {
            $this->jinit_Object_0();
            $this->initFields_ToastUtil_MakeToast();
            $this->context = $context;
            $this->string = $string;
            $this->time = $time;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                \android\widget\Toast::makeText_3($this->context, $this->string, $this->time)->show_0();
            } catch (\Throwable $jxN68021) {
                $jcN68021 = \JR::caught($jxN68021);
                if (($jcN68021 instanceof \java\lang\Exception)) {
                    $e = $jcN68021;
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN68021;
                }
            }
        }
}

\org\allbinary\android\ToastUtil::jclinit();
\org\allbinary\android\ToastUtil_MakeToast::jclinit();

