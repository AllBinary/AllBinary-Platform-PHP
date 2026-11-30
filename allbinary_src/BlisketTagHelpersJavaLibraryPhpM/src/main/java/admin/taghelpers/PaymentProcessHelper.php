<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentProcessHelper extends \admin\taghelpers\TagHelper {
    public $paymentProcessorComponent = null;
    public static $jci_PaymentProcessHelper = false;

    public static function jclinit() {
        if (self::$jci_PaymentProcessHelper) {
            return;
        }
        self::$jci_PaymentProcessHelper = true;
    }

    public function initFields_PaymentProcessHelper() {
        return $this;
    }
    public function jinit_PaymentProcessHelper_2($propertiesHashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_PaymentProcessHelper();
        $transformInfoInterface = \org\allbinary\logic\visual\transform\info\TransformInfoHttpFactory::getInstance_2($propertiesHashMap, $pageContext);
        $this->paymentProcessorComponent = (new \views\admin\payment\PaymentProcessorComponent())->jinit_PaymentProcessorComponent_1($transformInfoInterface);
        return $this;
    }
    public function process_0() {
        return $this->paymentProcessorComponent->view_0();
    }
}

\admin\taghelpers\PaymentProcessHelper::jclinit();

