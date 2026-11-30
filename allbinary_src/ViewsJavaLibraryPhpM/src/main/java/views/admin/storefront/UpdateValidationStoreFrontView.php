<?php
// Generated Code Do Not Modify
namespace views\admin\storefront;

class UpdateValidationStoreFrontView extends \views\admin\storefront\StoreFrontComponent implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_UpdateValidationStoreFrontView = false;

    public static function jclinit() {
        if (self::$jci_UpdateValidationStoreFrontView) {
            return;
        }
        self::$jci_UpdateValidationStoreFrontView = true;
    }

    public function initFields_UpdateValidationStoreFrontView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UpdateValidationStoreFrontView_1($transformInfoInterface) {
        $this->jinit_StoreFrontComponent_1($transformInfoInterface);
        $this->initFields_UpdateValidationStoreFrontView();
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            if ((\JR::same($this->newStoreFrontInterface->isValid_0(), false))) {
                $valid = false;
            }
            if ((\org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->newStoreFrontInterface->getName_0()) === null)) {
                $valid = false;
            }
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
            if ((\JR::same($this->newStoreFrontInterface->isValid_0(), false))) {
                $stringBuffer->append_1($this->newStoreFrontInterface->validationInfo_0());
            }
            if ((\org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->newStoreFrontInterface->getName_0()) === null)) {
                $stringBuffer->append_1('Store does not exist<br>');
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71683) {
            $jcN71683 = \JR::caught($jxN71683);
            if (($jcN71683 instanceof \java\lang\Exception)) {
                $e = $jcN71683;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN71683;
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

\views\admin\storefront\UpdateValidationStoreFrontView::jclinit();

