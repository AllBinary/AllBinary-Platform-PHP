<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\api3;

class HideVirtualKeyboardRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $logUtil = null;
    public $activity = null;
    public static $jci_HideVirtualKeyboardRunnable = false;

    public static function jclinit() {
        if (self::$jci_HideVirtualKeyboardRunnable) {
            return;
        }
        self::$jci_HideVirtualKeyboardRunnable = true;
    }

    public function initFields_HideVirtualKeyboardRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_HideVirtualKeyboardRunnable_1($activity) {
        $this->jinit_Object_0();
        $this->initFields_HideVirtualKeyboardRunnable();
        $this->activity = $activity;
        return $this;
    }
    public function run_0() {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $inputMethodManager = $this->activity->getSystemService_1(\android\content\Context::$INPUT_METHOD_SERVICE);
            $viewCompositeInterface = $this->activity;
            if (($viewCompositeInterface === null)) {
                \org\allbinary\logic\communication\log\ForcedLogUtil::log_2('Activity Null', $this);
            }
            $view = $viewCompositeInterface->getView_0();
            if (($view->getWindowToken_0() === null)) {
                $this->logUtil->putF_3('Unable to hide virtual keyboard as window token is null - This usually happens during loading when the view is not attached to a window', $this, $commonStrings->RUN);
                return;
            }
            $token = $view->getWindowToken_0();
            $inputMethodManager->hideSoftInputFromWindow_2($token, 0);
        } catch (\Throwable $jxN67691) {
            $jcN67691 = \JR::caught($jxN67691);
            if (($jcN67691 instanceof \java\lang\Exception)) {
                $e = $jcN67691;
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN67691;
            }
        }
    }
}

\org\allbinary\android\input\api3\HideVirtualKeyboardRunnable::jclinit();

