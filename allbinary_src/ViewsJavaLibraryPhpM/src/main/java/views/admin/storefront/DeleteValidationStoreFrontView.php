<?php
// Generated Code Do Not Modify
namespace views\admin\storefront;

class DeleteValidationStoreFrontView extends \views\admin\storefront\StoreFrontComponent implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_DeleteValidationStoreFrontView = false;

    public static function jclinit() {
        if (self::$jci_DeleteValidationStoreFrontView) {
            return;
        }
        self::$jci_DeleteValidationStoreFrontView = true;
    }

    public function initFields_DeleteValidationStoreFrontView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DeleteValidationStoreFrontView_1($transformInfoInterface) {
        $this->jinit_StoreFrontComponent_1($transformInfoInterface);
        $this->initFields_DeleteValidationStoreFrontView();
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            if ((\JR::same($this->newStoreFrontInterface->isNameValid_0(), false))) {
                $valid = false;
            }
            if ((\org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->newStoreFrontInterface->getName_0()) === null)) {
                $valid = false;
            }
            $this->newStoreFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->newStoreFrontInterface->getName_0());
            return $valid;
        } catch (\Throwable $jxN71242) {
            $jcN71242 = \JR::caught($jxN71242);
            if (($jcN71242 instanceof \java\lang\Exception)) {
                $e = $jcN71242;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71242;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\JR::same($this->newStoreFrontInterface->isNameValid_0(), false))) {
                $stringBuffer->append_1($this->newStoreFrontInterface->nameValidationInfo_0());
            }
            if ((\org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->newStoreFrontInterface->getName_0()) === null)) {
                $stringBuffer->append_1((\JR::str($this->newStoreFrontInterface) . ' does not exist.<br>'));
            }
            return 'Unkown Error';
        } catch (\Throwable $jxN71744) {
            $jcN71744 = \JR::caught($jxN71744);
            if (($jcN71744 instanceof \java\lang\Exception)) {
                $e = $jcN71744;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN71744;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\storefront\DeleteValidationStoreFrontView::jclinit();

