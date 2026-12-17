<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\loader;

class AbeFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $useCustomLoader = false;
    public static $jci_AbeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbeFactory) {
            return;
        }
        self::$jci_AbeFactory = true;
        self::$instance = (new \org\allbinary\logic\system\loader\AbeFactory())->jinit_AbeFactory_0();
    }

    public function initFields_AbeFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->useCustomLoader = false;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AbeFactory();
        return $this;
    }
    public function getInstance_2($abeClientInformation, $className) {
        try {
            return $this->getClass_2($abeClientInformation, $className)->newInstance_0();
        } catch (\Throwable $jxN69549) {
            $jcN69549 = \JR::caught($jxN69549);
            if (($jcN69549 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69549;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->put_4(('Failure for: ' . \JR::s($className)), $this, 'getInstance(classname)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN69549 instanceof \java\lang\Exception)) {
                $e = $jcN69549;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->put_4(('Failure for: ' . \JR::s($className)), $this, 'getInstance(classname)', $e);
            }
            return null;
            } else {
                throw $jxN69549;
            }
        }
    }
    public function getInstance_4($abeClientInformation, $className, $classes, $params) {
        $constructor = null;
        try {
            $parent = \org\allbinary\logic\system\loader\WebappClassLoaderInfo::getLoader_0();
            if ($this->useCustomLoader) {
                $loader = (new \org\allbinary\logic\system\loader\AbeClassLoader())->jinit_AbeClassLoader_2($parent, \org\allbinary\logic\system\security\AbKeys::getInstance_0()->getKey_2($abeClientInformation, $className));
                $myClass = $loader->loadClass_1($className);
                $constructor = $myClass->getConstructor_1($classes);
                return $constructor->newInstance_1($params);
            } else {
                $myClass = $parent->loadClass_1($className);
                $constructor = $myClass->getConstructor_1($classes);
                return $constructor->newInstance_1($params);
            }
        } catch (\Throwable $jxN70051) {
            $jcN70051 = \JR::caught($jxN70051);
            if (($jcN70051 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70051;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Failure for: ');
                $stringBuffer->append_1($className);
                $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
                $stringBuffer->append_1(\org\allbinary\logic\java\anyType\ConstructorUtil::view_2($constructor, \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE));
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, 'getInstance(className,params)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN70051 instanceof \java\lang\Exception)) {
                $e = $jcN70051;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Failure for: ');
                $stringBuffer->append_1($className);
                $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
                $stringBuffer->append_1(\org\allbinary\logic\java\anyType\ConstructorUtil::view_2($constructor, \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE));
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, 'getInstance(className,params)', $e);
            }
            return null;
            } else {
                throw $jxN70051;
            }
        }
    }
    public function getClass_2($abeClientInformation, $className) {
        try {
            $parent = \org\allbinary\logic\system\loader\WebappClassLoaderInfo::getLoader_0();
            if ($this->useCustomLoader) {
                $loader = (new \org\allbinary\logic\system\loader\AbeClassLoader())->jinit_AbeClassLoader_2($parent, \org\allbinary\logic\system\security\AbKeys::getInstance_0()->getKey_2($abeClientInformation, $className));
                $c = $loader->loadClass_1($className);
                return $c;
            } else {
                $c = $parent->loadClass_1($className);
                return $c;
            }
        } catch (\Throwable $jxN71379) {
            $jcN71379 = \JR::caught($jxN71379);
            if (($jcN71379 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71379;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->put_4(('Failure for: ' . \JR::s($className)), $this, 'getClass(className)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN71379 instanceof \java\lang\Exception)) {
                $e = $jcN71379;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->put_4(('Failure for: ' . \JR::s($className)), $this, 'getClass(className)', $e);
            }
            return null;
            } else {
                throw $jxN71379;
            }
        }
    }
}

\org\allbinary\logic\system\loader\AbeFactory::jclinit();

