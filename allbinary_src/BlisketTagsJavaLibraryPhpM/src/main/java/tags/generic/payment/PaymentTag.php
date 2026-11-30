<?php
// Generated Code Do Not Modify
namespace tags\generic\payment;

class PaymentTag extends \tags\StoreValidationTransformTag {
    public static $jci_PaymentTag = false;

    public static function jclinit() {
        if (self::$jci_PaymentTag) {
            return;
        }
        self::$jci_PaymentTag = true;
    }

    public function initFields_PaymentTag() {
        return $this;
    }
    public function jinit_PaymentTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_PaymentTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            $this->setName_1('Basic Payment View');
            $this->setObjectFile_1('views.generic.payment.ValidationView');
            if (($this->getCommand_0() !== null)) {
                if ((((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\money\payment\PaymentData::$VIEW) == 0) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\money\payment\PaymentData::$CHANGE) == 0)) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\money\payment\PaymentData::$ADDNEW) == 0))) {
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->DELETE) == 0)) {
                    return $this->EVAL_BODY_INCLUDE;
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\money\payment\PaymentData::$SELECT) == 0)) {
                    return $this->EVAL_BODY_INCLUDE;
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67531) {
            $jcN67531 = \JR::caught($jxN67531);
            if (($jcN67531 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN67531;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN67531 instanceof \java\lang\Exception)) {
                $e = $jcN67531;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67531;
            }
        }
    }
}

\tags\generic\payment\PaymentTag::jclinit();

