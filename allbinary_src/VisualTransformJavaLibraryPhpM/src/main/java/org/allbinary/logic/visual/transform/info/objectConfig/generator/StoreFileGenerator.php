<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig\generator;

class StoreFileGenerator extends \org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGenerator {
    public $logUtil = null;
    public $commonStrings = null;
    public $output = null;
    public $fileAbPath = null;
    public $file = null;
    public static $jci_StoreFileGenerator = false;

    public static function jclinit() {
        if (self::$jci_StoreFileGenerator) {
            return;
        }
        self::$jci_StoreFileGenerator = true;
    }

    public function initFields_StoreFileGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_StoreFileGenerator_1($transformInfoInterface) {
        $this->jinit_TransformInfoObjectConfigGenerator_0();
        $this->initFields_StoreFileGenerator();
        $httpTransformInfoInterface = $transformInfoInterface;
        $weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($httpTransformInfoInterface->getPropertiesHashMap_0(), $httpTransformInfoInterface->getPageContext_0());
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
        $stringBuffer->append_1($weblisketSession->getStoreName_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $abPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $fileName = $httpTransformInfoInterface->getPropertiesHashMap_0()->get_1(\org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->FILE);
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ($stringValidationUtil->isEmpty_1($fileName)) {
            $transformInfoHttpStoreInterface = $transformInfoInterface;
            $fileName = \JS::substring_1($transformInfoInterface->getName_0(), \JR::i32(\JS::length_0($transformInfoHttpStoreInterface->getStoreName_0()) + 1));
            $outputMappingHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $outputMappingHashMap->put_2(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->PREVIEW, 'Preview');
            $outputMappingHashMap->put_2(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->SMALL_PREVIEW, 'SmallPreview');
            $outputMappingHashMap->put_2(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $replace = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_1($outputMappingHashMap);
            $fileName = $replace->all_1($fileName);
        }
        if ($stringValidationUtil->isEmpty_1($fileName)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('TransformInfoObjectConfigGenerator FileName Not Specified'));
        }
        $tempOutput = $httpTransformInfoInterface->getPropertiesHashMap_0()->get_1(\org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->NAME);
        if ($stringValidationUtil->isEmpty_1($tempOutput)) {
            $tempOutput = \org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->DEFAULT;
        }
        $this->output = $tempOutput;
        if ($stringValidationUtil->isEmpty_1($this->output)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('TransformInfoObjectConfigGenerator Output=extension Not Specified'));
        }
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($fileName);
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
        $stringBuffer->append_1($this->output);
        $abPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($abPath->toString_0(), $stringBuffer->toString_0());
        $this->fileAbPath = $abPath;
        $this->file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($this->fileAbPath);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('File: ' . \JR::s($this->fileAbPath->toString_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function process_1($input) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3('Processing', $this, $this->commonStrings->PROCESS);
        }
        if ((!$this->file->exists_0())) {
            $this->file->createNewFile_0();
        }
        if ($this->file->exists_0()) {
            $inputStream = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1(\JS::getBytes_0($input));
            \org\allbinary\logic\io\file\FileUtil::getInstance_0()->write_2($inputStream, $this->file);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Could Not Create: ' . \JR::s($this->fileAbPath->toString_0()))));
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3('Processed', $this, $this->commonStrings->PROCESS);
        }
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\generator\StoreFileGenerator::jclinit();

