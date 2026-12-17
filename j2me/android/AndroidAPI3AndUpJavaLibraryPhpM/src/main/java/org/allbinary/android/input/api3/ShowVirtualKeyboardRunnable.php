<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\api3;

class ShowVirtualKeyboardRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $logUtil = null;
    public $activity = null;
    public static $jci_ShowVirtualKeyboardRunnable = false;

    public static function jclinit() {
        if (self::$jci_ShowVirtualKeyboardRunnable) {
            return;
        }
        self::$jci_ShowVirtualKeyboardRunnable = true;
    }

    public function initFields_ShowVirtualKeyboardRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShowVirtualKeyboardRunnable_1($activity) {
        $this->jinit_Object_0();
        $this->initFields_ShowVirtualKeyboardRunnable();
        $this->activity = $activity;
        return $this;
    }
    public function run_0() {
        try {
            $inputMethodManager = $this->activity->getSystemService_1(\android\content\Context::$INPUT_METHOD_SERVICE);
            $viewCompositeInterface = $this->activity;
            if (($viewCompositeInterface === null)) {
                \org\allbinary\logic\communication\log\ForcedLogUtil::log_2('Activity Null', $this);
            }
            $view = $viewCompositeInterface->getView_0();
            $inputMethodManager->toggleSoftInputFromWindow_3($view->getWindowToken_0(), \android\view\inputmethod\InputMethodManager::$SHOW_FORCED, 0);
        } catch (\Throwable $jxN69151) {
            $jcN69151 = \JR::caught($jxN69151);
            if (($jcN69151 instanceof \java\lang\Exception)) {
                $e = $jcN69151;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN69151;
            }
        }
    }
}

\org\allbinary\android\input\api3\ShowVirtualKeyboardRunnable::jclinit();

