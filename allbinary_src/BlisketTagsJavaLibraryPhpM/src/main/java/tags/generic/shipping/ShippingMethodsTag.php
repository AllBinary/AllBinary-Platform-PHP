<?php
// Generated Code Do Not Modify
namespace tags\generic\shipping;

class ShippingMethodsTag extends \tags\StoreValidationTransformTag {
    public static $jci_ShippingMethodsTag = false;

    public static function jclinit() {
        if (self::$jci_ShippingMethodsTag) {
            return;
        }
        self::$jci_ShippingMethodsTag = true;
    }

    public function initFields_ShippingMethodsTag() {
        return $this;
    }
    public function jinit_ShippingMethodsTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_ShippingMethodsTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                $this->setName_1('Basic Shipping View');
                $this->setObjectFile_1('views.generic.shipping.ValidationView');
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67442) {
            $jcN67442 = \JR::caught($jxN67442);
            if (($jcN67442 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN67442;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN67442 instanceof \java\lang\Exception)) {
                $e = $jcN67442;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67442;
            }
        }
    }
}

\tags\generic\shipping\ShippingMethodsTag::jclinit();

