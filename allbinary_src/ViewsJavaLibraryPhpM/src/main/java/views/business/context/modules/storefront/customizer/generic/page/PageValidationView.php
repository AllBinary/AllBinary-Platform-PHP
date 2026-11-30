<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\generic\page;

class PageValidationView extends \views\business\context\modules\storefront\customizer\generic\page\PageView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_PageValidationView = false;

    public static function jclinit() {
        if (self::$jci_PageValidationView) {
            return;
        }
        self::$jci_PageValidationView = true;
    }

    public function initFields_PageValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PageValidationView_1($transformInfoInterface) {
        $this->jinit_PageView_1($transformInfoInterface);
        $this->initFields_PageValidationView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'PageViewValidation()');
        }
        return $this;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->IS_VALID);
            }
            $transformInfoEntityInterface = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
            $pageObjectConfigInterface = $this->getTransformInfoInterface_0()->getObjectConfigInterface_0();
            $allViewsToBeModifiedVector = $pageObjectConfigInterface->getGroupTransforms_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Views To Be Modified: ' . ($allViewsToBeModifiedVector->size_0())), $this, 'get(transformInfoInterface)');
            }
            $size = $allViewsToBeModifiedVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $transformInfoInterface = $allViewsToBeModifiedVector->get_1($index);
                $viewNameOfViewToBeModified = $transformInfoInterface->getName_0();
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1($this->getTransformInfoInterface_0()->getName_0());
                    $stringBuffer->append_1(' is modifying view: ');
                    $stringBuffer->append_1($viewNameOfViewToBeModified);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'insert()');
                }
                $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
                $specifiedTransformInfoInterface = $transformInfoEntityInterface->get_3($viewNameOfViewToBeModified, $httpTransformInfoInterface->getPropertiesHashMap_0(), $httpTransformInfoInterface->getPageContext_0());
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1($this->getTransformInfoInterface_0()->getName_0());
                    $stringBuffer->append_1(' is adding data to view: ');
                    $stringBuffer->append_1($viewNameOfViewToBeModified);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'insert()');
                }
                $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                $title = \JS::substring_1($specifiedTransformInfoInterface->getName_0(), \JS::length_0($this->getTransformInfoInterface_0()->getStoreName_0()));
                if ((\JS::compareTo_1($title, 'index') == 0)) {
                    $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->TEXT, (\JR::s($this->getTransformInfoInterface_0()->getStoreName_0()) . ' - Home Page'));
                } else {
                    $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->TEXT, ((\JR::s($this->getTransformInfoInterface_0()->getStoreName_0()) . ' -') . \JR::s($title)));
                }
                $pageValidation = (new \org\allbinary\logic\visual\transform\template\customizer\page\PageValidation())->jinit_PageValidation_1($hashMap);
                if ((\JR::same($pageValidation->isValid_0(), false))) {
                    $isValid = false;
                }
                if ((\JR::same($isValid, true))) {
                    $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
                    $document->appendChild_1($pageValidation->toXmlNode_1($document));
                    $documentString = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document);
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1($viewNameOfViewToBeModified);
                        $stringBuffer->append_1(' is changing data in ');
                        $stringBuffer->append_1(\JV::toString_0($specifiedTransformInfoInterface->getDataFilePath_0()));
                        $stringBuffer->append_1(" to the following data:\n");
                        $stringBuffer->append_1($documentString);
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
                    }
                    \views\business\context\modules\storefront\customizer\CustomizerUtil::getInstance_0()->write_2($specifiedTransformInfoInterface, $documentString);
                }
            }
            return $isValid;
        } catch (\Throwable $jxN75276) {
            $jcN75276 = \JR::caught($jxN75276);
            if (($jcN75276 instanceof \java\lang\Exception)) {
                $e = $jcN75276;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN75276;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $transformInfoEntityInterface = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
            $objectConfig = $this->getTransformInfoInterface_0()->getObjectConfigInterface_0();
            $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
            $allViewsToBeModifiedVector = $objectConfig->getGroupTransforms_0();
            $size = $allViewsToBeModifiedVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $transformInfoInterface = $allViewsToBeModifiedVector->get_1($index);
                $viewNameOfViewToBeModified = $transformInfoInterface->getName_0();
                $specifiedTransformInfoInterface = $transformInfoEntityInterface->get_3($viewNameOfViewToBeModified, $httpTransformInfoInterface->getPropertiesHashMap_0(), $httpTransformInfoInterface->getPageContext_0());
                $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                $title = \JS::substring_1($specifiedTransformInfoInterface->getName_0(), \JS::length_0($this->getTransformInfoInterface_0()->getStoreName_0()));
                if ((\JS::compareTo_1($title, 'index') == 0)) {
                    $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->TEXT, (\JR::s($this->getTransformInfoInterface_0()->getStoreName_0()) . ' - Home Page'));
                } else {
                    $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->TEXT, ((\JR::s($this->getTransformInfoInterface_0()->getStoreName_0()) . ' -') . \JR::s($title)));
                }
                $pageValidation = (new \org\allbinary\logic\visual\transform\template\customizer\page\PageValidation())->jinit_PageValidation_1($hashMap);
                if ((\JR::same($pageValidation->isValid_0(), false))) {
                    $stringBuffer->append_1(('TransformInfo Name for PageValidation:' . \JR::s($specifiedTransformInfoInterface->getName_0())));
                    $stringBuffer->append_1(('PageValidation:' . \JR::str($hashMap)));
                    $stringBuffer->append_1(('PageValidation Info:' . \JR::str($pageValidation->validationInfo_0())));
                }
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN77850) {
            $jcN77850 = \JR::caught($jxN77850);
            if (($jcN77850 instanceof \java\lang\Exception)) {
                $e = $jcN77850;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'An auto generated page name was invalid.';
            } else {
                throw $jxN77850;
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

\views\business\context\modules\storefront\customizer\generic\page\PageValidationView::jclinit();

