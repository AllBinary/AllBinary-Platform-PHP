<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload\media;

class UploadMediaSingleton extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $readerFileTypesHashMap = null;
    public $writerFileTypesHashMap = null;
    public static $jci_UploadMediaSingleton = false;
    public static $uploadMedia = null;

    public static function jclinit() {
        if (self::$jci_UploadMediaSingleton) {
            return;
        }
        self::$jci_UploadMediaSingleton = true;
    }

    public function initFields_UploadMediaSingleton() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_UploadMediaSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_UploadMediaSingleton();
        $this->readerFileTypesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $this->writerFileTypesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap = \org\allbinary\logic\visual\media\MediaData::toHashMap_0();
        $set = $hashMap->keySet_0();
        $mediaDataNameArray = $set->toArray_0();
        $size = \count($mediaDataNameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $mediaDataName = $mediaDataNameArray[$index];
            $mediaData = $hashMap->get_1($mediaDataName);
            $this->readerFileTypesHashMap->put_2($mediaData->getName_0(), $mediaData->getType_0());
        }
        $mediaIOUtil = \org\allbinary\logic\visual\media\MediaIOUtil::getInstance_0();
        $RESIZABLE_MEDIA = \org\allbinary\logic\visual\media\MediaTypeData::getInstance_0()->RESIZABLE_MEDIA;
        $readerFileTypes = $mediaIOUtil->getReaderFormatNames_0();
        $index = 0;
        for (; ($index < \count($readerFileTypes)); $index = \JR::i32($index + 1)) {
            $this->readerFileTypesHashMap->put_2($readerFileTypes[$index], $RESIZABLE_MEDIA);
        }
        $writerFileTypes = $mediaIOUtil->getWriterFormatNames_0();
        $index = 0;
        for (; ($index < \count($writerFileTypes)); $index = \JR::i32($index + 1)) {
            $this->writerFileTypesHashMap->put_2($writerFileTypes[$index], $RESIZABLE_MEDIA);
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Supported Media Readers: ');
            $stringBuffer->append_1($this->readerFileTypesHashMap->toString_0());
            $stringBuffer->append_1(' Writers: ');
            $stringBuffer->append_1($this->writerFileTypesHashMap->toString_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public static function getInstance_0() {
        if ((self::$uploadMedia === null)) {
            self::$uploadMedia = (new \org\allbinary\logic\communication\http\file\upload\media\UploadMediaSingleton())->jinit_UploadMediaSingleton_0();
        }
        return self::$uploadMedia;
    }
    public function isReaderSupported_1($mediaFileType) {
        return $this->readerFileTypesHashMap->containsKey_1($mediaFileType);
    }
    public function isWriterSupported_1($mediaFileType) {
        return $this->readerFileTypesHashMap->containsKey_1($mediaFileType);
    }
    public function isSupported_1($mediaFileType) {
        return ($this->isReaderSupported_1($mediaFileType) && $this->isWriterSupported_1($mediaFileType));
    }
    public function isMedia_2($mediaFileType, $aMediaType) {
        return ($this->isReaderMedia_2($mediaFileType, $aMediaType) && $this->isWriterMedia_2($mediaFileType, $aMediaType));
    }
    public function isReaderMedia_2($mediaFileType, $aMediaType) {
        return $this->isMedia_3($mediaFileType, $aMediaType, $this->readerFileTypesHashMap);
    }
    public function isWriterMedia_2($mediaFileType, $aMediaType) {
        return $this->isMedia_3($mediaFileType, $aMediaType, $this->writerFileTypesHashMap);
    }
    public function isMedia_3($mediaFileType, $aMediaType, $hashMap) {
        if ($hashMap->containsKey_1($mediaFileType)) {
            $mediaType = $hashMap->get_1($mediaFileType);
            if ((\JS::compareTo_1($mediaType, $aMediaType) == 0)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}

\org\allbinary\logic\communication\http\file\upload\media\UploadMediaSingleton::jclinit();

