<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\resource;

class ResourceUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $context = null;
    public $resources = null;
    public $hashMap = null;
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
        $this->context = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        $this->resources = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        $this->hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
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
    public function getContext_0() {
        return $this->context;
    }
    public function setContextFromActivity_1($activity) {
        $this->context = $activity;
    }
    public function setContext_1($aContext) {
        $this->context = $aContext;
    }
    public function getResourceId_1($resource) {
        $value = $this->hashMap->get_1($resource);
        if ((!\JR::same(\org\allbinary\debug\DebugFactory::getInstance_0(), \org\allbinary\debug\NoDebug::getInstance_0()))) {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($resource)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON)->append_1(\JN::toString_0($value))->toString_0(), $this, 'getResourceId');
        }
        return $value;
    }
    public function addResource_2($resource, $value) {
        if ((!\JR::same(\org\allbinary\debug\DebugFactory::getInstance_0(), \org\allbinary\debug\NoDebug::getInstance_0()))) {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($resource)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON)->append_1(\JN::toString_0($value))->toString_0(), $this, 'addResource');
            if ($this->containsDuplicate_2($resource, $value)) {
                \org\allbinary\logic\communication\log\ForcedLogUtil::log_2((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Found Duplicate Resource: ')->append_1($resource)->toString_0(), $this);
            }
        }
        $this->hashMap->put_2($resource, $value);
    }
    public function containsDuplicate_2($resource, $value) {
        $objectArray = \org\allbinary\util\HashtableUtil::getInstance_0()->getKeysAsArray_1($this->hashMap);
        $index = \count($objectArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $integer = $this->hashMap->get_1($objectArray[$index]);
            if (($resource !== $objectArray[$index])) {
                if (($value !== $integer)) {
                    if ((\JN::intValue_0($value) == \JN::intValue_0($integer))) {
                        return true;
                    }
                }
            }
        }
        return false;
    }
    public function setResources_1($resources) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Resource Loader: ')->append_1(\JR::getClass($resources)->getName_0())->toString_0(), $this, 'setResources');
        $this->resources = $resources;
    }
    public function getResourceAsStream_1($resource) {
        $integer = $this->hashMap->get_1($resource);
        $id = \JN::intValue_0($integer);
        $resources = ($this->resources);
        $inputStream = $resources->openRawResource_1($id);
        if (($inputStream !== null)) {
            return $inputStream;
        }
        return $inputStream;
    }
}

\org\allbinary\data\resource\ResourceUtil::jclinit();

