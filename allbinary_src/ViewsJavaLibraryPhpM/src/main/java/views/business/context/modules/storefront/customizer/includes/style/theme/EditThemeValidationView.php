<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\style\theme;

class EditThemeValidationView extends \views\business\context\modules\storefront\customizer\includes\style\theme\ThemeCustomizerView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_EditThemeValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditThemeValidationView) {
            return;
        }
        self::$jci_EditThemeValidationView = true;
    }

    public function initFields_EditThemeValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EditThemeValidationView_1($transformInfoInterface) {
        $this->jinit_ThemeCustomizerView_1($transformInfoInterface);
        $this->initFields_EditThemeValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            $categoryFactoryInterface = (new \org\allbinary\business\category\store\theme\StoreThemeCategoryFactory())->jinit_StoreThemeCategoryFactory_1($this->getTransformInfoInterface_0());
            $categoryLoaderInterface = \org\allbinary\data\tree\category\CategoryLoaderFactory::getInstance_1($categoryFactoryInterface);
            $rootStoreThemeCategoryInterface = $categoryFactoryInterface->getRootInstance_0();
            $storeThemeCategoryInterface = $categoryLoaderInterface->getAll_1($rootStoreThemeCategoryInterface);
            $this->validationInterface = (new \org\allbinary\business\category\store\theme\StoreThemeCategoryPathValidationView())->jinit_StoreThemeCategoryPathValidationView_1($storeThemeCategoryInterface);
            $isValid = $this->validationInterface->isValid_0();
            $domNodeInterface = $this->validationInterface;
            $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
            $document->appendChild_1($domNodeInterface->toXmlNode_1($document));
            $documentString = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->putF_3(('Setting Data: ' . \JR::s($documentString)), $this, $this->commonStrings->CONSTRUCTOR);
            }
            $this->getTransformInfoInterface_0()->setData_1($documentString);
            return $isValid;
        } catch (\Throwable $jxN71125) {
            $jcN71125 = \JR::caught($jxN71125);
            if (($jcN71125 instanceof \java\lang\Exception)) {
                $e = $jcN71125;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71125;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->validationInterface->validationInfo_0());
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72092) {
            $jcN72092 = \JR::caught($jxN72092);
            if (($jcN72092 instanceof \java\lang\Exception)) {
                $e = $jcN72092;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN72092;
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

\views\business\context\modules\storefront\customizer\includes\style\theme\EditThemeValidationView::jclinit();

