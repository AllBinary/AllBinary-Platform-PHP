<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\theme;

class ThemeValidation extends \java\lang\Object_ implements \org\allbinary\logic\visual\theme\ThemeInterface, \org\allbinary\logic\control\validate\ValidationInterface, \org\allbinary\data\tree\dom\DomNodeInterface, \org\allbinary\logic\visual\transform\info\CompositeTransformInfoInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $transformInfoInterface = null;
    public $styleValidationInterface = null;
    public $themeName = null;
    public $themePreviewImageName = null;
    public $webAppAbPath = null;
    public $categoryAbPath = null;
    public $fileAbPath = null;
    public static $jci_ThemeValidation = false;

    public static function jclinit() {
        if (self::$jci_ThemeValidation) {
            return;
        }
        self::$jci_ThemeValidation = true;
    }

    public function initFields_ThemeValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ThemeValidation_3($transformInfoInterface, $cssStyleValidation, $categoryThemePath) {
        $this->jinit_Object_0();
        $this->initFields_ThemeValidation();
        $this->transformInfoInterface = $transformInfoInterface;
        $pathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $pathUtil = \org\allbinary\logic\io\path\PathUtil::getInstance_0();
        $this->categoryAbPath = $pathUtil->removeNameFromPath_1($categoryThemePath);
        $this->themeName = $pathData->getNameFromPath_1($categoryThemePath);
        $this->styleValidationInterface = $cssStyleValidation;
        $this->init_0();
        return $this;
    }
    public function jinit_ThemeValidation_2_TransformInfoInterface_HashMap($transformInfoInterface, $hashMap) {
        $this->jinit_Object_0();
        $this->initFields_ThemeValidation();
        $this->transformInfoInterface = $transformInfoInterface;
        $categoryThemeAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($hashMap->get_1(\org\allbinary\logic\visual\theme\ThemeData::getInstance_0()->PATH), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $pathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $pathUtil = \org\allbinary\logic\io\path\PathUtil::getInstance_0();
        $this->categoryAbPath = $pathUtil->removeNameFromPath_1($categoryThemeAbPath->toString_0());
        $this->themeName = $pathData->getNameFromPath_1($categoryThemeAbPath->toString_0());
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('CategoryThemePath: ');
            $stringBuffer->append_1($categoryThemeAbPath->toString_0());
            $stringBuffer->append_1(' & CategoryPath: ');
            $stringBuffer->append_1($this->categoryAbPath->toString_0());
            $stringBuffer->append_1(' & ThemeName: ');
            $stringBuffer->append_1($this->themeName);
            $this->logUtil->putF_3('Http Request Constructor', $this, $stringBuffer->toString_0());
        }
        $this->init_0();
        return $this;
    }
    public function jinit_ThemeValidation_2_StoreThemeCategoryInterface_Node($storeThemeCategoryInterface, $node) {
        $this->jinit_Object_0();
        $this->initFields_ThemeValidation();
        $this->transformInfoInterface = $storeThemeCategoryInterface->getTransformInfoInterface_0();
        $this->categoryAbPath = $storeThemeCategoryInterface->getPath_0();
        $themeNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\theme\ThemeData::getInstance_0()->NAME, $node->getChildNodes_0());
        $valueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\data\tree\dom\DomData::$VALUE, $themeNameNode->getChildNodes_0());
        $this->themeName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($valueNode);
        $previewImageNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\theme\ThemeData::getInstance_0()->PREVIEW_IMAGE_NAME, $node->getChildNodes_0());
        $previewImageNameValueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\data\tree\dom\DomData::$VALUE, $previewImageNameNode->getChildNodes_0());
        $this->themePreviewImageName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($previewImageNameValueNode);
        $this->webAppAbPath = $storeThemeCategoryInterface->getWebAppPath_0();
        $this->init_1($storeThemeCategoryInterface);
        return $this;
    }
    public function init_0() {
        $categoryFactoryInterface = (new \org\allbinary\business\category\store\theme\StoreThemeCategoryFactory())->jinit_StoreThemeCategoryFactory_1($this->getTransformInfoInterface_0());
        $categoryLoaderInterface = \org\allbinary\data\tree\category\CategoryLoaderFactory::getInstance_1($categoryFactoryInterface);
        $rootStoreThemeCategoryInterface = $categoryFactoryInterface->getRootInstance_0();
        $this->init_1($rootStoreThemeCategoryInterface);
    }
    public function init_1($storeThemeCategoryInterface) {
        $this->fileAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\JV::toString_0($storeThemeCategoryInterface->getRootFilePath_0())) . \JR::s($this->categoryAbPath->toString_0())), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->webAppAbPath = $storeThemeCategoryInterface->getWebAppPath_0();
    }
    public function getTransformInfoInterface_0() {
        return $this->transformInfoInterface;
    }
    public function getName_0() {
        return $this->themeName;
    }
    public function getPreviewImageName_0() {
        return $this->themePreviewImageName;
    }
    public function getPreviewImagePath_0() {
        return (\JR::s($this->webAppAbPath->toString_0()) . \JR::s($this->categoryAbPath->toString_0()));
    }
    public function getPath_0() {
        return $this->categoryAbPath->toString_0();
    }
    public function getCssStyleValidation_0() {
        if (($this->styleValidationInterface === null)) {
            $cssStyleFileAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($this->fileAbPath->toString_0(), ((\JR::s($this->themeName) . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP)) . \JR::s(\org\allbinary\business\category\CategoryData::getInstance_0()->UNCRYPTED_EXTENSION)));
            $cryptFileReader = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\business\category\CategoryData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\business\category\CategoryData::getInstance_0()->ENCRYPTED_EXTENSION);
            $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($cryptFileReader->get_1($cssStyleFileAbPath));
            $this->styleValidationInterface = (new \org\allbinary\logic\visual\transform\template\customizer\includes\style\css\template\retail\CssStyleValidation())->jinit_CssStyleValidation_1($document);
        }
        return $this->styleValidationInterface;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->IS_VALID);
            }
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->categoryAbPath->toString_0(), \org\allbinary\logic\communication\sql\AbSqlData::$MINSTRING, \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $isValid = false;
            }
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->themeName, \org\allbinary\logic\communication\sql\AbSqlData::$MINSTRING, \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $isValid = false;
            }
            if ((!\JV::booleanValue_0($this->getCssStyleValidation_0()->isValid_0()))) {
                $isValid = false;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('End: ' . \JR::str($isValid)), $this, $this->commonStrings->IS_VALID);
            }
            return $isValid;
        } catch (\Throwable $jxN76455) {
            $jcN76455 = \JR::caught($jxN76455);
            if (($jcN76455 instanceof \java\lang\Exception)) {
                $e = $jcN76455;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN76455;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Theme Validation Error');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN77303) {
            $jcN77303 = \JR::caught($jxN77303);
            if (($jcN77303 instanceof \java\lang\Exception)) {
                $e = $jcN77303;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN77303;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function getKey_0() {
        return $this->getName_0();
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->add_1($this->getName_0());
        $vector->add_1($this->getPath_0());
        $vector->add_1($this->getPreviewImageName_0());
        $vector->add_1($this->getPreviewImagePath_0());
        return $vector;
    }
    public function toHashMap_0() {
        $themeData = \org\allbinary\logic\visual\theme\ThemeData::getInstance_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2($themeData->NAME, $this->getName_0());
        $hashMap->put_2($themeData->PATH, $this->getPath_0());
        $hashMap->put_2($themeData->PREVIEW_IMAGE_NAME, $this->getPreviewImageName_0());
        $hashMap->put_2($themeData->PREVIEW_IMAGE_PATH, $this->getPreviewImagePath_0());
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\theme\ThemeData::getInstance_0()->NAME, $this->toHashMap_0());
        $domNodeInterface = $this->getCssStyleValidation_0();
        $node->appendChild_1($domNodeInterface->toXmlNode_1($document));
        return $node;
    }
    public function jinit_ThemeValidation_2($a1, $a2) {
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'HashMap')) {
            return $this->jinit_ThemeValidation_2_TransformInfoInterface_HashMap($a1, $a2);
        }
        if (\JR::isA($a1, 'StoreThemeCategoryInterface') && \JR::isA($a2, 'Node')) {
            return $this->jinit_ThemeValidation_2_StoreThemeCategoryInterface_Node($a1, $a2);
        }
        return $this->jinit_ThemeValidation_2_TransformInfoInterface_HashMap($a1, $a2);
    }
}

\org\allbinary\logic\visual\theme\ThemeValidation::jclinit();

