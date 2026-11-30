<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\resource;

class ResourceUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ResourceUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ResourceUtil) {
            return;
        }
        self::$jci_ResourceUtil = true;
        self::$instance = (new \org\allbinary\data\resource\ResourceUtil())->jinit_ResourceUtil_0();
    }

    public function initFields_ResourceUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ResourceUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ResourceUtil();
        return $this;
    }
    public function setLoadingPaths_2($path, $ext) {
        $this->logUtil->putF_3(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED, $this, 'setLoadingPaths');
    }
    public function getResourceAsStream_1($resource) {
        $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resource);
        if (($inputStream === null)) {
            $inputStream = $this->getResourceAsStreamAtStart_2($resource, 2);
            if (($inputStream === null)) {
                $inputStream = $this->getResourceAsStreamAtStart_2($resource, 1);
                if (($inputStream === null)) {
                    $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $index = \JS::lastIndexOf_1($resource, 47);
                    $resourcePath = \JS::substring_1($resource, \JR::i32($index + 1));
                    $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                    if (($inputStream === null)) {
                        $resourcePath = \JS::substring_1($resource, $index);
                        $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                        if (($inputStream === null)) {
                            $RES = 'res';
                            $resourcePath = $stringMaker->append_1($RES)->append_1(\JS::substring_1($resource, $index))->toString_0();
                            $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                            if (($inputStream === null)) {
                                $stringMaker->delete_2(0, $stringMaker->length_0());
                                $resourcePath = $stringMaker->append_1('/')->append_1($RES)->append_1(\JS::substring_1($resource, $index))->toString_0();
                                $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                                $COLON = \org\allbinary\string\CommonSeps::getInstance_0()->COLON;
                                if (($inputStream === null)) {
                                    $stringMaker->delete_2(0, $stringMaker->length_0());
                                    $resourcePath = $stringMaker->append_1($RES)->append_1($COLON)->append_1(\JS::substring_1($resource, $index))->toString_0();
                                    $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                                    if (($inputStream === null)) {
                                        $stringMaker->delete_2(0, $stringMaker->length_0());
                                        $resourcePath = $stringMaker->append_1($RES)->append_1($COLON)->append_1(\JS::substring_1($resource, \JR::i32($index + 1)))->toString_0();
                                        $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                                        if (($inputStream === null)) {
                                            $RESOURCE_STRING = 'resource';
                                            $stringMaker->delete_2(0, $stringMaker->length_0());
                                            $resourcePath = $stringMaker->append_1($RESOURCE_STRING)->append_1($COLON)->append_1(\JS::substring_1($resource, $index))->toString_0();
                                            $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                                            if (($inputStream === null)) {
                                                $stringMaker->delete_2(0, $stringMaker->length_0());
                                                $resourcePath = $stringMaker->append_1($RESOURCE_STRING)->append_1($COLON)->append_1(\JS::substring_1($resource, \JR::i32($index + 1)))->toString_0();
                                                $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
                                                if (($inputStream === null)) {
                                                    $stringMaker->delete_2(0, $stringMaker->length_0());
                                                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringMaker->append_1('Unable to obtain: ')->append_1($resource)->toString_0()));
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return $inputStream;
    }
    public function getResourceAsStreamAtStart_2($resource, $startIndex) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = \JS::indexOf_1($resource, \org\allbinary\string\CommonSeps::getInstance_0()->COLON);
        $resourcePath = \JS::substring_1($resource, \JR::i32($index + $startIndex));
        $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
        if (($inputStream !== null)) {
            return $inputStream;
        }
        return $inputStream;
    }
    public function addResource_2($resource, $value) {
    }
}

\org\allbinary\data\resource\ResourceUtil::jclinit();

