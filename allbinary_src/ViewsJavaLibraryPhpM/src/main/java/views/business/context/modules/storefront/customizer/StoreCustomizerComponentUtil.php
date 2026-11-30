<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer;

class StoreCustomizerComponentUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_StoreCustomizerComponentUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreCustomizerComponentUtil) {
            return;
        }
        self::$jci_StoreCustomizerComponentUtil = true;
        self::$instance = (new \views\business\context\modules\storefront\customizer\StoreCustomizerComponentUtil())->jinit_StoreCustomizerComponentUtil_0();
    }

    public function initFields_StoreCustomizerComponentUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreCustomizerComponentUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreCustomizerComponentUtil();
        return $this;
    }
    public function generate_2($abeClientInformation, $transformInfoInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Generating Modified Views For: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'generateModifiedViews()');
        }
        $customizerUtil = \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0();
        $allCustomizedViews = $customizerUtil->getTransformInfoObjectConfigGroupComponentNodes_1($transformInfoInterface);
        $size = $allCustomizedViews->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextTransformInfoInterface = $allCustomizedViews->get_1($index);
            $allViewsToBeModified = $customizerUtil->getTransformInfoObjectConfigComponentNodesToCustomize_2($transformInfoInterface, $nextTransformInfoInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('View or component that was modified by a Customizer: ' . \JR::s($nextTransformInfoInterface->getName_0())), $this, 'generateModifiedViews()');
            }
            $this->generate_3($abeClientInformation, $transformInfoInterface, $allViewsToBeModified);
        }
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function generate_3($abeClientInformation, $transformInfoInterface, $allViewsToBeModifiedVector) {
        $customizerUtil = \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0();
        $size = $allViewsToBeModifiedVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextTransformInfoInterface = $allViewsToBeModifiedVector->get_1($index);
            $specifiedTransformInfoInterface = $customizerUtil->getTransformInfoInterfaceToCustomize_2($transformInfoInterface, $nextTransformInfoInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Retrieved: ' . \JR::s($specifiedTransformInfoInterface->getName_0())), $this, 'generateModifiedViews()');
            }
            \org\allbinary\logic\visual\transform\generator\TransformGeneratorUtil::getInstance_0()->generate_3($abeClientInformation, $nextTransformInfoInterface, $specifiedTransformInfoInterface);
        }
    }
}

\views\business\context\modules\storefront\customizer\StoreCustomizerComponentUtil::jclinit();

