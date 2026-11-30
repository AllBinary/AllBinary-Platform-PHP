<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties;

class CategoryPropertiesValidationView extends \org\allbinary\business\category\properties\CategoryPropertiesView implements \org\allbinary\logic\control\validate\ValidationInterface {
    public $logUtil = null;
    public static $jci_CategoryPropertiesValidationView = false;

    public static function jclinit() {
        if (self::$jci_CategoryPropertiesValidationView) {
            return;
        }
        self::$jci_CategoryPropertiesValidationView = true;
    }

    public function initFields_CategoryPropertiesValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryPropertiesValidationView_1($categoryPropertiesInterface) {
        $this->jinit_CategoryPropertiesView_1($categoryPropertiesInterface);
        $this->initFields_CategoryPropertiesValidationView();
        return $this;
    }
    public function isValid_0() {
        return $this->categoryPropertiesInterface->isValid_0();
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->categoryPropertiesInterface->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN69089) {
            $jcN69089 = \JR::caught($jxN69089);
            if (($jcN69089 instanceof \java\lang\Exception)) {
                $e = $jcN69089;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation info error', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Data';
            } else {
                throw $jxN69089;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
}

\org\allbinary\business\category\properties\CategoryPropertiesValidationView::jclinit();

