<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\widgets\logo;

class LogoValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $logoFileItem = null;
    public $logoAbPath = null;
    public $logoFile = null;
    public $isFile = false;
    public static $jci_LogoValidation = false;

    public static function jclinit() {
        if (self::$jci_LogoValidation) {
            return;
        }
        self::$jci_LogoValidation = true;
    }

    public function initFields_LogoValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_LogoValidation_0() {
        $this->jinit_Validation_0();
        $this->initFields_LogoValidation();
        $this->isFile = false;
        $this->logoAbPath = null;
        $this->logoFile = null;
        return $this;
    }
    public function jinit_LogoValidation_1_Node($node) {
        $this->jinit_Validation_0();
        $this->initFields_LogoValidation();
        $this->isFile = false;
        $this->logoAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(\org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGEPATH, $node->getChildNodes_0())->getNodeValue_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->logoFile = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGEFILENAME, $node->getChildNodes_0())->getNodeValue_0();
        return $this;
    }
    public function jinit_LogoValidation_1_HashMap($hashMap) {
        $this->jinit_Validation_0();
        $this->initFields_LogoValidation();
        $this->isFile = true;
        $this->getFormData_1($hashMap);
        return $this;
    }
    public function getFormData_1($hashMap) {
        $this->logoFileItem = $hashMap->get_1(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGE);
        $this->logoAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($hashMap->get_1(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGEPATH), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        if (($this->logoFileItem !== null)) {
            $this->logoFile = \org\allbinary\logic\communication\http\request\HttpRequestUtil::getInstance_0()->generateFileName_1($this->logoFileItem->getName_0());
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('HashMap: ');
            $stringBuffer->append_1($hashMap->toString_0());
            $stringBuffer->append_1("\nLogoFileName: ");
            $stringBuffer->append_1($this->logoFile);
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'getFormData()');
        }
    }
    public function isValid_0() {
        try {
            $valid = true;
            $fileData = \org\allbinary\logic\io\file\FileData::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('LogoValidation', $this, $this->commonStrings->IS_VALID);
            }
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->logoAbPath->toString_0(), 0, 512))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(('logoPath is invalid: ' . \JR::s($this->logoAbPath->toString_0())), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->logoFile, $fileData->MINLEN, $fileData->MAXLEN))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(('logoFile is invalid: ' . \JR::s($this->logoFile)), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            if ($this->isFile) {
                if (($this->logoFileItem === null)) {
                    return false;
                }
                if ((($this->logoFileItem->getSize_0() > $fileData->MAXIMAGEFILESIZE) || ($this->logoFileItem->getSize_0() < $fileData->MINIMAGEFILESIZE))) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $this->logUtil->putF_3(((('Image File Is Not The Right Size. ' . ($fileData->MINIMAGEFILESIZE)) . '< > ') . ($fileData->MAXIMAGEFILESIZE)), $this, $this->commonStrings->IS_VALID);
                    }
                    return false;
                }
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Logo Validation: ' . \JR::str($valid)), $this, $this->commonStrings->IS_VALID);
            }
            return $valid;
        } catch (\Throwable $jxN72461) {
            $jcN72461 = \JR::caught($jxN72461);
            if (($jcN72461 instanceof \java\lang\Exception)) {
                $e = $jcN72461;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN72461;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Logo is not valid.');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN73836) {
            $jcN73836 = \JR::caught($jxN73836);
            if (($jcN73836 instanceof \java\lang\Exception)) {
                $e = $jcN73836;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN73836;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function toHashMap_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGE, $stringUtil->EMPTY_STRING);
        if (($this->logoFile !== null)) {
            $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGEPATH, $this->logoAbPath->toString_0());
            $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGEFILENAME, $this->logoFile);
        } else {
            $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGEPATH, null);
            $hashMap->put_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->IMAGEFILENAME, $this->logoFile);
        }
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->toHashMap_0();
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->NAME, $hashMap);
    }
    public function processLogoFile_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Processing logoFile: ');
            $stringBuffer->append_1($this->logoAbPath->toString_0());
            $stringBuffer->append_1($this->logoFile);
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'processLogoFile()');
        }
        (new \org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoImageFileUtil())->jinit_LogoImageFileUtil_2($this->logoAbPath, $this->logoFile)->saveFiles_1($this->logoFileItem);
    }
    public function jinit_LogoValidation_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_LogoValidation_1_Node($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_LogoValidation_1_HashMap($a1);
        }
        return $this->jinit_LogoValidation_1_Node($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoValidation::jclinit();

