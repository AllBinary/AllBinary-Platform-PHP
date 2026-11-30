<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfo extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\info\TransformInfoInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $abeClientInformation = null;
    public $isChild = false;
    public $name = null;
    public $storeName = null;
    public $objectFileName = null;
    public $anyType = null;
    public $objectConfigFileName = null;
    public $objectConfigInterface = null;
    public $template = null;
    public $templateFileName = null;
    public $dataFileName = null;
    public $data = null;
    public static $jci_TransformInfo = false;

    public static function jclinit() {
        if (self::$jci_TransformInfo) {
            return;
        }
        self::$jci_TransformInfo = true;
    }

    public function initFields_TransformInfo() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        $this->isChild = false;
        $this->data = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_TransformInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfo();
        return $this;
    }
    public function jinit_TransformInfo_1($name) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfo();
        $this->setName_1($name);
        return $this;
    }
    public function jinit_TransformInfo_5($name, $objectFileName, $objectConfigFileName, $templateFileName, $dataFileName) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfo();
        $this->setName_1($name);
        $this->setObjectFile_1($objectFileName);
        $this->setObjectConfigFile_1($objectConfigFileName);
        $this->setTemplateFile_1($templateFileName);
        $this->setDataFile_1($dataFileName);
        return $this;
    }
    public function override_1($hashMap) {
        $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        $aName = $hashMap->get_1($transformInfoData->NAME);
        if ((!$stringValidationUtil->isEmpty_1($aName))) {
            $this->name = $aName;
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('TransformInfo properties overridden for: ');
            $stringBuffer->append_1($this->getName_0());
            $stringBuffer->append_1("\n properties: ");
            $stringBuffer->append_1($hashMap->toString_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'override(HashMap hashMap)');
        }
        $aStoreName = $hashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        if ((!$stringValidationUtil->isEmpty_1($aStoreName))) {
            $this->storeName = $aStoreName;
        }
        $aObjectFileName = $hashMap->get_1($transformInfoData->OBJECTFILENAME);
        if ((!$stringValidationUtil->isEmpty_1($aObjectFileName))) {
            $this->objectFileName = $aObjectFileName;
        }
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
        $stringBuffer->append_1($this->storeName);
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $fileAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $aObject = $hashMap->get_1($transformInfoData->OBJECT);
        if ((!$stringValidationUtil->isEmpty_1($aObject))) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('TransformInfo override view Object for: ' . \JR::s($this->getName_0())), $this, 'override(HashMap hashMap)');
            }
            $fileDataString = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\viewObject\TransformInfoObjectData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\viewObject\TransformInfoObjectData::getInstance_0()->ENCRYPTED_EXTENSION)->get_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($fileAbPath->toString_0(), $aObject));
            if (($fileDataString !== null)) {
                $this->anyType = $fileDataString;
            }
        }
        if ((!$stringValidationUtil->isEmpty_1($hashMap->get_1($transformInfoData->OBJECTCONFIG)))) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('TransformInfo override ObjectConfig for: ' . \JR::s($this->getName_0())), $this, 'override(HashMap hashMap)');
            }
            $this->setObjectConfig_1($hashMap->get_1($transformInfoData->OBJECTCONFIG));
        }
        $objectConfigFileName = $hashMap->get_1($transformInfoData->OBJECTCONFIGFILENAME);
        if ((!$stringValidationUtil->isEmpty_1($objectConfigFileName))) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('TransformInfo override ObjectConfig File for: ' . \JR::s($this->getName_0())), $this, 'override(HashMap hashMap)');
            }
            $this->setObjectConfigFile_1($objectConfigFileName);
        }
        $type = $hashMap->get_1(\org\allbinary\logic\io\OutputTypeData::getInstance_0()->NAME);
        if ((!$stringValidationUtil->isEmpty_1($type))) {
            if (($this->getObjectConfigInterface_0() === null)) {
                $this->setObjectConfigInterface_1((new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig())->jinit_TransformInfoObjectConfig_1($this));
            }
            $this->getObjectConfigInterface_0()->setOutputTypeName_1($type);
        }
        $aTemplateFileName = $hashMap->get_1($transformInfoData->TEMPLATEFILENAME);
        if ((!$stringValidationUtil->isEmpty_1($aTemplateFileName))) {
            $this->templateFileName = $aTemplateFileName;
        }
        $aTemplate = $hashMap->get_1($transformInfoData->TEMPLATE);
        if ((!$stringValidationUtil->isEmpty_1($aTemplate))) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('TransformInfo override Template for: ' . \JR::s($this->getName_0())), $this, 'override(HashMap hashMap)');
            }
            $fileDataString = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->ENCRYPTED_EXTENSION)->get_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($fileAbPath->toString_0(), $aTemplate));
            if ((!$stringValidationUtil->isEmpty_1($fileDataString))) {
                $this->template = $fileDataString;
            }
        }
        $aDataFileName = $hashMap->get_1($transformInfoData->DATAFILENAME);
        if ((!$stringValidationUtil->isEmpty_1($aDataFileName))) {
            $this->dataFileName = $aDataFileName;
        }
        $aData = $hashMap->get_1($transformInfoData->DATA);
        if ((!$stringValidationUtil->isEmpty_1($aData))) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('TransformInfo override Data for: ' . \JR::s($this->getName_0())), $this, 'override(HashMap hashMap)');
            }
            $fileDataString = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\data\TransformInfoDataData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\data\TransformInfoDataData::getInstance_0()->ENCRYPTED_EXTENSION)->get_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($fileAbPath->toString_0(), $aData));
            if ((!$stringValidationUtil->isEmpty_1($fileDataString))) {
                $this->data = $fileDataString;
            }
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Name: ');
            $stringBuffer->append_1($aName);
            $stringBuffer->append_1("\nTemp Object File: ");
            $stringBuffer->append_1($aObject);
            $stringBuffer->append_1("\nTemp Object Config File: ");
            $stringBuffer->append_1($this->getObjectConfigFilePath_0()->toString_0());
            $stringBuffer->append_1("\nTemp Template File: ");
            $stringBuffer->append_1($aTemplate);
            $stringBuffer->append_1("\nTemp Data File: ");
            $stringBuffer->append_1($aData);
            $stringBuffer->append_1("\nStore Name: ");
            $stringBuffer->append_1($aStoreName);
            $stringBuffer->append_1("\nObjectFile: ");
            $stringBuffer->append_1($this->getObjectFile_0());
            $stringBuffer->append_1('->TransformInfo');
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'TransformInfoInterface(HashMap)');
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
            $this->logUtil->putF_3($this->log_0(), $this, 'override');
        }
    }
    public function log_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Name: ');
        $stringBuffer->append_1($this->name);
        $stringBuffer->append_1("\nObject File: ");
        $stringBuffer->append_1($this->objectFileName);
        $stringBuffer->append_1("\nObject Config File Path: ");
        $stringBuffer->append_1($this->getObjectConfigFile_0());
        $stringBuffer->append_1("\nTemplate File: ");
        $stringBuffer->append_1($this->templateFileName);
        $stringBuffer->append_1("\nData File: ");
        $stringBuffer->append_1($this->dataFileName);
        $stringBuffer->append_1("\nStore Name: ");
        $stringBuffer->append_1($this->storeName);
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1($this->getObjectFile_0());
        $stringBuffer->append_1('->TransformInfo');
        $stringBuffer->append_1('TransformInfoInterface(HashMap)');
        return $stringBuffer->toString_0();
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function getStoreName_0() {
        return $this->storeName;
    }
    public function setObject_1($anyType) {
        $this->anyType = $anyType;
    }
    public function setObjectFile_1($value) {
        $this->objectFileName = $value;
    }
    public function setTemplate_1($value) {
        $this->template = $value;
    }
    public function setTemplateFile_1($value) {
        $this->templateFileName = $value;
    }
    public function setObjectConfigFileName_1($value) {
        $this->objectConfigFileName = $value;
    }
    public function setObjectConfigFile_1($value) {
        $this->objectConfigFileName = $value;
        $this->setObjectConfigInterface_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $this, $this->getObjectConfigFilePath_0()));
    }
    public function setObjectConfig_1($value) {
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($value);
        $this->setObjectConfigInterface_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $this, $document));
    }
    public function setDataFile_1($value) {
        $this->dataFileName = $value;
    }
    public function setData_1($value) {
        $this->data = $value;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getObject_0() {
        return $this->anyType;
    }
    public function getObjectFile_0() {
        return $this->objectFileName;
    }
    public function getTemplate_0() {
        return $this->template;
    }
    public function getTemplateFile_0() {
        return $this->templateFileName;
    }
    public function getTemplateFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbFilePath())->jinit_AbFilePath_1($this->getTemplateFile_0());
    }
    public function getObjectConfigFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbFilePath())->jinit_AbFilePath_1($this->getObjectConfigFile_0());
    }
    public function getDataFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbFilePath())->jinit_AbFilePath_1($this->getDataFile_0());
    }
    public function getObjectConfigFile_0() {
        return $this->objectConfigFileName;
    }
    public function getData_0() {
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        $dataFileString = $this->getDataFile_0();
        if ((!$stringValidationUtil->isEmpty_1($dataFileString))) {
            try {
                $fileData = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\data\TransformInfoDataData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\data\TransformInfoDataData::getInstance_0()->ENCRYPTED_EXTENSION)->get_1($this->getDataFilePath_0());
                if ((!$stringValidationUtil->isEmpty_1($this->data))) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $this->logUtil->putF_3(('Data File overriding existing data: ' . \JR::str($this->getDataFilePath_0())), $this, 'getData()');
                    }
                }
                $this->data = $fileData;
            } catch (\Throwable $jxN81595) {
                $jcN81595 = \JR::caught($jxN81595);
                if (($jcN81595 instanceof \java\lang\Exception)) {
                    $e = $jcN81595;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                    $this->logUtil->put_4(('Could Not Load Data from: ' . \JR::str($this->getDataFile_0())), $this, 'getData()', $e);
                }
                } else {
                    throw $jxN81595;
                }
            }
        }
        try {
            if ((!$stringValidationUtil->isEmpty_1($this->data))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                    $this->logUtil->putF_3(('Data: ' . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1(\org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($this->data)))), $this, 'getData()');
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('Name: ');
                    $stringBuffer->append_1($this->name);
                    $stringBuffer->append_1("\nEmpty Data For: ");
                    $stringBuffer->append_1($dataFileString);
                    $stringBuffer->append_1("\nPath: ");
                    $stringBuffer->append_1($this->getDataFilePath_0()->toFileSystemString_0());
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'getData()');
                    }
                }
            }
        } catch (\Throwable $jxN82064) {
            $jcN82064 = \JR::caught($jxN82064);
            if (($jcN82064 instanceof \java\lang\Exception)) {
                $e = $jcN82064;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4(('Could Not Preview Data: ' . \JR::s($this->data)), $this, 'getData()', $e);
            }
            } else {
                throw $jxN82064;
            }
        }
        return $this->data;
    }
    public function getDataDocument_0() {
        $localData = $this->getData_0();
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ($stringValidationUtil->isEmpty_1($localData)) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->putF_3('No Data So Creating New Document', $this, 'getDataDocument()');
            }
            return \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
        } else {
            $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($localData);
            return $document;
        }
    }
    public function getDataFile_0() {
        return $this->dataFileName;
    }
    public function toHashMap_0() {
        $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2($transformInfoData->NAME, $this->name);
        $hashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
        $hashMap->put_2($transformInfoData->OBJECTFILENAME, $this->objectFileName);
        $hashMap->put_2($transformInfoData->OBJECT, $this->anyType);
        $hashMap->put_2($transformInfoData->OBJECTCONFIGFILENAME, $this->getObjectConfigFile_0());
        $hashMap->put_2($transformInfoData->OBJECTCONFIG, \org\allbinary\logic\control\crypt\Encoder::encode_1(\JS::getBytes_0($this->getObjectConfigInterface_0()->toString_0())));
        $hashMap->put_2($transformInfoData->TEMPLATEFILENAME, $this->templateFileName);
        $hashMap->put_2($transformInfoData->TEMPLATE, $this->template);
        $hashMap->put_2($transformInfoData->DATAFILENAME, $this->dataFileName);
        $hashMap->put_2($transformInfoData->DATA, \org\allbinary\logic\control\crypt\Encoder::encode_1(\JS::getBytes_0($this->data)));
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $hashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED, $time);
        return $hashMap;
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->add_1($this->name);
        $vector->add_1($this->storeName);
        $vector->add_1($this->objectFileName);
        $vector->add_1($this->anyType);
        $vector->add_1($this->getObjectConfigFile_0());
        $vector->add_1(\org\allbinary\logic\control\crypt\Encoder::encode_1(\JS::getBytes_0($this->getObjectConfigInterface_0()->toString_0())));
        $vector->add_1($this->templateFileName);
        $vector->add_1($this->template);
        $vector->add_1($this->dataFileName);
        $vector->add_1(\org\allbinary\logic\control\crypt\Encoder::encode_1(\JS::getBytes_0($this->data)));
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $vector->add_1($time);
        $vector->add_1($time);
        return $vector;
    }
    public function getKey_0() {
        return $this->getName_0();
    }
    public function setChild_0() {
        $this->isChild = true;
    }
    public function isChild_0() {
        return $this->isChild;
    }
    public function getObjectConfigInterface_0() {
        return $this->objectConfigInterface;
    }
    public function setObjectConfigInterface_1($objectConfigInterface) {
        $this->objectConfigInterface = $objectConfigInterface;
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfo::jclinit();

