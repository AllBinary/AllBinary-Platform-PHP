<?php
// Generated Code Do Not Modify
namespace tags\generic\address\shipping;

class TaxAddressTag extends \tags\StoreValidationTransformTag {
    public static $jci_TaxAddressTag = false;

    public static function jclinit() {
        if (self::$jci_TaxAddressTag) {
            return;
        }
        self::$jci_TaxAddressTag = true;
    }

    public function initFields_TaxAddressTag() {
        return $this;
    }
    public function jinit_TaxAddressTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_TaxAddressTag();
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                    $this->setName_1('Basic Shipping Address View');
                    $this->setObjectFile_1('views.generic.address.shipping.TaxValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$NEW) == 0)) {
                    $this->setName_1('Basic Shipping Address View');
                    $this->setObjectFile_1('views.generic.address.shipping.NewValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->INSERT) == 0)) {
                    $this->setName_1('Basic Shipping Address View');
                    $this->setObjectFile_1('views.generic.address.shipping.AddTaxValidationView');
                } else if ((\JV::compareTo_1($this->getCommand_0(), $this->commonStrings->UPDATE) == 0)) {
                    $this->setName_1('Basic Shipping Address View');
                    $this->setObjectFile_1('views.generic.address.shipping.UpdateTaxValidationView');
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN67447) {
            $jcN67447 = \JR::caught($jxN67447);
            if (($jcN67447 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN67447;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN67447 instanceof \java\lang\Exception)) {
                $e = $jcN67447;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN67447;
            }
        }
    }
}

\tags\generic\address\shipping\TaxAddressTag::jclinit();

