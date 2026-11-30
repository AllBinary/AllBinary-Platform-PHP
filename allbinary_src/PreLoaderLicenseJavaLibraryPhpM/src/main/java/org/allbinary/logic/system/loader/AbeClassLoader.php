<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\loader;

class AbeClassLoader extends \java\lang\ClassLoader {
    public $logUtil = null;
    public $abCryptUtil = null;
    public $LOAD_CLASS = null;
    public $ENCRYPTED_EXTENSION = null;
    public $key = null;
    public static $jci_AbeClassLoader = false;
    public static $classes = null;
    public static $PATH = null;

    public static function jclinit() {
        if (self::$jci_AbeClassLoader) {
            return;
        }
        self::$jci_AbeClassLoader = true;
        self::$classes = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
    }

    public function initFields_AbeClassLoader() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abCryptUtil = \org\allbinary\logic\system\security\AbCryptUtil::getInstance_0();
        $this->LOAD_CLASS = 'loadClass';
        $this->ENCRYPTED_EXTENSION = (\JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP) . 'abc');
        return $this;
    }
    public function jinit_AbeClassLoader_2($parent, $key) {
        $this->jinit_ClassLoader_1($parent);
        $this->initFields_AbeClassLoader();
        $this->key = $key;
        self::$PATH = (\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . 'WEB-INF/classes/');
        return $this;
    }
    public function findLoadedClass1_1($name) {
        return self::$classes->get_1($name);
    }
    public function loadClass_1($name) {
        return $this->loadClass_2($name, false);
    }
    public function loadClass_2($name, $resolve) {
        $loadedWith = 'findLoadedClass1';
        $logBuffer = (new \org\allbinary\logic\communication\log\LogBuffer())->jinit_LogBuffer_0();
        try {
            $myClass = $this->findLoadedClass1_1($name);
            if (($myClass === null)) {
                try {
                    $loadedWith = 'super.loadClass';
                    $normalClass = parent::loadClass_2($name, $resolve);
                    if (($normalClass !== null)) {
                        return $normalClass;
                    }
                } catch (\Throwable $jxN71326) {
                    $jcN71326 = \JR::caught($jxN71326);
                    if (($jcN71326 instanceof \java\lang\ClassNotFoundException)) {
                        $e = $jcN71326;
                    $logBuffer->add_1(\org\allbinary\logic\communication\log\LogFactory::getInstance_4(((('Failed to Load Class: ' . \JR::s($name)) . "\nwith: ") . \JR::s($loadedWith)), $this, $this->LOAD_CLASS, $e));
                    } else if (($jcN71326 instanceof \java\lang\Exception)) {
                        $e = $jcN71326;
                    $logBuffer->add_1(\org\allbinary\logic\communication\log\LogFactory::getInstance_4(((('Failed to Load Class: ' . \JR::s($name)) . "\nwith: ") . \JR::s($loadedWith)), $this, $this->LOAD_CLASS, $e));
                    } else if (($jcN71326 instanceof \java\lang\NoClassDefFoundError)) {
                        $e = $jcN71326;
                    $logBuffer->add_1(\org\allbinary\logic\communication\log\LogFactory::getInstanceF_3(((('NoClassDefFoundError Failed Loaded Class: ' . \JR::s($name)) . "\nwith: ") . \JR::s($loadedWith)), $this, $this->LOAD_CLASS));
                    } else {
                        throw $jxN71326;
                    }
                }
                $classBytes = $this->loadClassBytesFromFile_1($name);
                if (($classBytes === null)) {
                    throw \JR::t((new \java\lang\ClassNotFoundException())->jinit_ClassNotFoundException_1(((('My Bytes not loaded for: ' . \JR::s($name)) . "\nwith: ") . 'loadClassBytes')));
                }
                $myClass = $this->defineClass_4($name, $classBytes, 0, \count($classBytes));
                if (($myClass === null)) {
                    throw \JR::t((new \java\lang\ClassNotFoundException())->jinit_ClassNotFoundException_1(((('My Class Not Defineable for: ' . \JR::s($name)) . "\nwith: ") . 'loadClassBytes')));
                }
                self::$classes->put_2($name, $myClass);
            } else {
                $logBuffer->add_1(\org\allbinary\logic\communication\log\LogFactory::getInstanceF_3(((('Already Loaded: ' . \JR::s($name)) . "\nwith: ") . \JR::s($loadedWith)), $this, $this->LOAD_CLASS));
            }
            $this->resolveClass_1($myClass);
            return $myClass;
        } catch (\Throwable $jxN71139) {
            $jcN71139 = \JR::caught($jxN71139);
            if (($jcN71139 instanceof \java\lang\Exception)) {
                $e = $jcN71139;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $logBuffer->logAll_0();
                $this->logUtil->put_4(((('Failure loading: ' . \JR::s($name)) . "\nwith: ") . \JR::s($loadedWith)), $this, $this->LOAD_CLASS, $e);
            }
            return null;
            } else {
                throw $jxN71139;
            }
        }
    }
    public function loadClassBytesFromFile_1($name) {
        $in = null;
        $cname = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        try {
            $cname = ((\JR::s(self::$PATH) . \JR::s(\JS::replace_2($name, 46, \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATORCHAR))) . \JR::s($this->ENCRYPTED_EXTENSION));
            $in = (new \java\io\FileInputStream())->jinit_FileInputStream_1($cname);
            $decrypted = $this->abCryptUtil->decrypt_2($in, $this->key);
            return $decrypted;
        } catch (\Throwable $jxN72593) {
            $jcN72593 = \JR::caught($jxN72593);
            if (($jcN72593 instanceof \java\io\IOException)) {
                $e = $jcN72593;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->put_4(((('(Before LogBuffer Output) Failure loading Encrypted: ' . \JR::s($name)) . ' File: ') . \JR::s($cname)), 'AbeClassLoader', 'loadClassBytes', $e);
            }
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($in);
            } else if (($jcN72593 instanceof \java\lang\Exception)) {
                $e = $jcN72593;
            $loadedWith = 'loadClassBytes';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->put_4(((((('(Before LogBuffer Output) Failed to Loaded Class: ' . \JR::s($name)) . ' File: ') . \JR::s($cname)) . "\nwith: ") . \JR::s($loadedWith)), $this, 'loadClassBytes', $e);
            }
            } else if (($jcN72593 instanceof \java\lang\NoClassDefFoundError)) {
                $e = $jcN72593;
            $loadedWith = 'loadClassBytes';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->putF_3(((((('(Before LogBuffer Output) NoClassDefFoundError Failed Loaded Class: ' . \JR::s($name)) . ' File: ') . \JR::s($cname)) . "\nwith: ") . \JR::s($loadedWith)), $this, 'loadClassBytes');
            }
            } else {
                throw $jxN72593;
            }
        }
        return null;
    }
    public function oldLoadClass_2($name, $resolve) {
        $loadedWith = 'findLoadedClass1';
        try {
            $myClass = $this->findLoadedClass1_1($name);
            if (($myClass === null)) {
                try {
                    $loadedWith = 'super.loadClass';
                    $normalClass = parent::loadClass_2($name, $resolve);
                    if (($normalClass !== null)) {
                        return $normalClass;
                    }
                } catch (\Throwable $jxN73829) {
                    $jcN73829 = \JR::caught($jxN73829);
                    if (($jcN73829 instanceof \java\lang\ClassNotFoundException)) {
                        $e = $jcN73829;
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADER)) {
                        $this->logUtil->putF_3(((('Failed Loaded Class: ' . \JR::s($name)) . ' with: ') . \JR::s($loadedWith)), $this, $this->LOAD_CLASS);
                    }
                    } else if (($jcN73829 instanceof \java\lang\Exception)) {
                        $e = $jcN73829;
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADER)) {
                        $this->logUtil->putF_3(((('Failed Loaded Class: ' . \JR::s($name)) . ' with: ') . \JR::s($loadedWith)), $this, $this->LOAD_CLASS);
                    }
                    } else if (($jcN73829 instanceof \java\lang\NoClassDefFoundError)) {
                        $e = $jcN73829;
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADER)) {
                        $this->logUtil->putF_3(((('Failed Loaded Class: ' . \JR::s($name)) . ' with: ') . \JR::s($loadedWith)), $this, $this->LOAD_CLASS);
                    }
                    } else {
                        throw $jxN73829;
                    }
                }
                $loadedWith = 'loadClassBytes';
                $classBytes = $this->loadClassBytesFromFile_1($name);
                if (($classBytes === null)) {
                    throw \JR::t((new \java\lang\ClassNotFoundException())->jinit_ClassNotFoundException_1(('Bytes not loaded for: ' . \JR::s($name))));
                }
                $myClass = $this->defineClass_4($name, $classBytes, 0, \count($classBytes));
                if (($myClass === null)) {
                    throw \JR::t((new \java\lang\ClassNotFoundException())->jinit_ClassNotFoundException_1(('Class Not Defineable for: ' . \JR::s($name))));
                }
                self::$classes->put_2($name, $myClass);
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADER)) {
                    $this->logUtil->putF_3(((('Already Loaded: ' . \JR::s($name)) . ' with: ') . \JR::s($loadedWith)), $this, $this->LOAD_CLASS);
                }
            }
            $this->resolveClass_1($myClass);
            return $myClass;
        } catch (\Throwable $jxN73596) {
            $jcN73596 = \JR::caught($jxN73596);
            if (($jcN73596 instanceof \java\lang\Exception)) {
                $e = $jcN73596;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LOADERERROR)) {
                $this->logUtil->put_4(('Failure loading: ' . \JR::s($name)), 'AbeClassLoader', $this->LOAD_CLASS, $e);
            }
            return null;
            } else {
                throw $jxN73596;
            }
        }
    }
}

\org\allbinary\logic\system\loader\AbeClassLoader::jclinit();

