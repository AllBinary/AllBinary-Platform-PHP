<?php
// Generated Code Do Not Modify
namespace views\admin\storefront\statistics;

class ValidationStoreFrontStatisticsView extends \views\admin\storefront\statistics\StoreFrontStatisticsComponent implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $newStoreFrontInterface = null;
    public static $jci_ValidationStoreFrontStatisticsView = false;

    public static function jclinit() {
        if (self::$jci_ValidationStoreFrontStatisticsView) {
            return;
        }
        self::$jci_ValidationStoreFrontStatisticsView = true;
    }

    public function initFields_ValidationStoreFrontStatisticsView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ValidationStoreFrontStatisticsView_1($transformInfoInterface) {
        $this->jinit_StoreFrontStatisticsComponent_1($transformInfoInterface);
        $this->initFields_ValidationStoreFrontStatisticsView();
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            return $valid;
        } catch (\Throwable $jxN70628) {
            $jcN70628 = \JR::caught($jxN70628);
            if (($jcN70628 instanceof \java\lang\Exception)) {
                $e = $jcN70628;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70628;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Never');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70898) {
            $jcN70898 = \JR::caught($jxN70898);
            if (($jcN70898 instanceof \java\lang\Exception)) {
                $e = $jcN70898;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN70898;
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

\views\admin\storefront\statistics\ValidationStoreFrontStatisticsView::jclinit();

