<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\template;

class InsertCustomizerValidationView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $viewName = null;
    public static $jci_InsertCustomizerValidationView = false;

    public static function jclinit() {
        if (self::$jci_InsertCustomizerValidationView) {
            return;
        }
        self::$jci_InsertCustomizerValidationView = true;
    }

    public function initFields_InsertCustomizerValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InsertCustomizerValidationView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_InsertCustomizerValidationView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $requestHashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($this->getPageContext_0())->toHashMap_0();
        $this->viewName = $requestHashMap->get_1(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME);
        return $this;
    }
    public function isValid_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Started Validation', $this, $this->commonStrings->IS_VALID);
            }
            $isValid = true;
            if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->viewName)) {
                $isValid = false;
            } else {
                $objectConfig = (new \views\business\context\modules\storefront\customizer\template\objectConfig\NoTemplateTransformInfoObjectConfig())->jinit_NoTemplateTransformInfoObjectConfig_2($this->getTransformInfoInterface_0(), $this->getTransformInfoInterface_0()->getObjectConfigInterface_0()->toXmlDoc_0());
                $componentVector = $objectConfig->getGroupTransforms_0();
                $size = $componentVector->size_0();
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('Pointing ');
                    $stringBuffer->appendint_1($componentVector->size_0());
                    $stringBuffer->append_1(' Components');
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
                }
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $transformInfo = $componentVector->get_1($index);
                    $transformInfoName = $transformInfo->getName_0();
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $this->logUtil->putF_3(('Setting Template Component with ViewName: ' . \JR::s($transformInfoName)), $this, $this->commonStrings->IS_VALID);
                    }
                    $componentInterface = \org\allbinary\logic\visual\transform\TransformFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $transformInfoName, $this->getTransformInfoInterface_0());
                    $templateViewObjectConfig = (new \views\business\context\modules\storefront\customizer\template\objectConfig\InsertTemplateCustomizerTransformInfoObjectConfig())->jinit_InsertTemplateCustomizerTransformInfoObjectConfig_2($componentInterface->getTransformInfoInterface_0(), $componentInterface->getTransformInfoInterface_0()->getObjectConfigInterface_0()->toXmlDoc_0());
                    $storeName = $this->getTransformInfoInterface_0()->getStoreName_0();
                    $endIndex = \JR::i32(\JS::indexOf_1($this->viewName, $storeName) + \JS::length_0($storeName));
                    $storePrepend = \JS::substring_2($this->viewName, 0, $endIndex);
                    $viewNamePostfix = \JS::substring_2($this->viewName, $endIndex, \JS::length_0($this->viewName));
                    $newViewNameStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $newViewNameStringBuffer->append_1($storePrepend);
                    $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
                    $transformInfosData = \org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0();
                    if ((\JS::indexOf_1($transformInfoName, $transformInfosData->SMALL_PREVIEW) >= 0)) {
                        $newViewNameStringBuffer->append_1($commonSeps->SPACE);
                        $newViewNameStringBuffer->append_1($transformInfosData->SMALL_PREVIEW);
                    } else if ((\JS::indexOf_1($transformInfoName, $transformInfosData->PREVIEW) >= 0)) {
                        $newViewNameStringBuffer->append_1($commonSeps->SPACE);
                        $newViewNameStringBuffer->append_1($transformInfosData->PREVIEW);
                    }
                    $newViewNameStringBuffer->append_1($commonSeps->SPACE);
                    $newViewNameStringBuffer->append_1($viewNamePostfix);
                    if ((\JS::indexOf_1($transformInfoName, \org\allbinary\logic\visual\transform\info\GeneratorTransformInfoData::$NAME) >= 0)) {
                        $newViewNameStringBuffer->append_1($commonSeps->SPACE);
                        $newViewNameStringBuffer->append_1(\org\allbinary\logic\visual\transform\info\GeneratorTransformInfoData::$NAME);
                    }
                    $newViewName = $newViewNameStringBuffer->toString_0();
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('Template Component: ');
                        $stringBuffer->append_1($transformInfoName);
                        $stringBuffer->append_1("\n Now Pointing To View Name: ");
                        $stringBuffer->append_1($newViewName);
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
                    }
                    $templateViewObjectConfig->set_1($newViewName);
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('Template Component: ');
                        $stringBuffer->append_1($transformInfoName);
                        $stringBuffer->append_1("\n with ObjectConfig: ");
                        $stringBuffer->append_1($templateViewObjectConfig->toString_0());
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
                    }
                    $componentInterface->getTransformInfoInterface_0()->setObjectConfigInterface_1($templateViewObjectConfig);
                    $updatedTransformInfoHashMap = $componentInterface->getTransformInfoInterface_0()->toHashMap_0();
                    \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0()->update_1($updatedTransformInfoHashMap);
                }
            }
            return $isValid;
        } catch (\Throwable $jxN73016) {
            $jcN73016 = \JR::caught($jxN73016);
            if (($jcN73016 instanceof \java\lang\Exception)) {
                $e = $jcN73016;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN73016;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Error: Template Name Is Empty.');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN76081) {
            $jcN76081 = \JR::caught($jxN76081);
            if (($jcN76081 instanceof \java\lang\Exception)) {
                $e = $jcN76081;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN76081;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function view_0() {
        return \views\ValidationOnlyTempUtil::getInstance_0()->view_1($this);
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\business\context\modules\storefront\customizer\template\InsertCustomizerValidationView::jclinit();

