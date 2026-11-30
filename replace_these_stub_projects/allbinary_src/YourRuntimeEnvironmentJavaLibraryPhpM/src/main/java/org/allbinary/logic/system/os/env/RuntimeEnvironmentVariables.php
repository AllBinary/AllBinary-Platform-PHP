<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\env;

class RuntimeEnvironmentVariables extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_RuntimeEnvironmentVariables = false;

    public static function jclinit() {
        if (self::$jci_RuntimeEnvironmentVariables) {
            return;
        }
        self::$jci_RuntimeEnvironmentVariables = true;
    }

    public function initFields_RuntimeEnvironmentVariables() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_RuntimeEnvironmentVariables_0() {
        $this->jinit_Object_0();
        $this->initFields_RuntimeEnvironmentVariables();
        return $this;
    }
    public function getTest1_0() {
        return \java\lang\System::getProperty_1('java.java.home');
    }
    public function getVariable_1($var) {
        $environmentVariables = $this->get_0();
        return $environmentVariables->getProperty_1($var);
    }
    public function get_0() {
        try {
            $process = null;
            $environmentVariables = (new \java\util\Properties())->jinit_Properties_0();
            $operatingSystemInterface = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0();
            $osName = $operatingSystemInterface->getName_0();
            $linuxCommand = 'env';
            $windowsCommand = 'cmd.exe /c set';
            $solarisCommand = $linuxCommand;
            $operatingSystems = \org\allbinary\logic\system\os\OperatingSystems::getInstance_0();
            if ((\JS::compareTo_1($osName, $operatingSystems->LINUX) == 0)) {
                $process = \java\lang\Runtime::getRuntime_0()->exec_1($linuxCommand);
            } else if ((\JS::indexOf_1($osName, $operatingSystems->WINDOWS) >= 0)) {
                $process = \java\lang\Runtime::getRuntime_0()->exec_1($windowsCommand);
            } else if ((\JS::compareTo_1($osName, $operatingSystems->SOLARIS) == 0)) {
                $process = \java\lang\Runtime::getRuntime_0()->exec_1($solarisCommand);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_0());
            }
            $processInputStreamReader = (new \java\io\InputStreamReader())->jinit_InputStreamReader_1($process->getInputStream_0());
            $bufferedReader = (new \java\io\BufferedReader())->jinit_BufferedReader_1($processInputStreamReader);
            $keyValuePair = null;
            while (((($keyValuePair = $bufferedReader->readLine_0())) !== null)) {
                $index = \JS::indexOf_1($keyValuePair, 61);
                $key = \JS::substring_2($keyValuePair, 0, $index);
                $value = \JS::substring_1($keyValuePair, \JR::i32($index + 1));
                $environmentVariables->put_2($key, $value);
            }
            return $environmentVariables;
        } catch (\Throwable $jxN69621) {
            $jcN69621 = \JR::caught($jxN69621);
            if (($jcN69621 instanceof \java\lang\Exception)) {
                $e = $jcN69621;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'get()', $e);
            }
            return null;
            } else {
                throw $jxN69621;
            }
        }
    }
    public function getTempDir_0() {
        try {
            return \java\lang\System::getProperty_1('java.io.tmpdir');
        } catch (\Throwable $jxN70881) {
            $jcN70881 = \JR::caught($jxN70881);
            if (($jcN70881 instanceof \java\lang\Exception)) {
                $e = $jcN70881;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getTempDir()', $e);
            }
            return null;
            } else {
                throw $jxN70881;
            }
        }
    }
    public function getLibraryPath_0() {
        try {
            return \java\lang\System::getProperty_1('java.library.path');
        } catch (\Throwable $jxN71119) {
            $jcN71119 = \JR::caught($jxN71119);
            if (($jcN71119 instanceof \java\lang\Exception)) {
                $e = $jcN71119;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getLibraryPath()', $e);
            }
            return null;
            } else {
                throw $jxN71119;
            }
        }
    }
    public function getClassPath_0() {
        try {
            return \java\lang\System::getProperty_1('java.class.path');
        } catch (\Throwable $jxN71357) {
            $jcN71357 = \JR::caught($jxN71357);
            if (($jcN71357 instanceof \java\lang\Exception)) {
                $e = $jcN71357;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getClassPath()', $e);
            }
            return null;
            } else {
                throw $jxN71357;
            }
        }
    }
    public function updateLibraryPath_1($libPath) {
        try {
            $existingPath = $this->getLibraryPath_0();
            \java\lang\System::setProperty_2('java.library.path', ((\JR::s($libPath) . ':') . \JR::s($existingPath)));
        } catch (\Throwable $jxN71595) {
            $jcN71595 = \JR::caught($jxN71595);
            if (($jcN71595 instanceof \java\lang\Exception)) {
                $e = $jcN71595;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'updateLibraryPath()', $e);
            }
            } else {
                throw $jxN71595;
            }
        }
    }
    public function getUserHome_0() {
        try {
            return \java\lang\System::getProperty_1('user.home');
        } catch (\Throwable $jxN71914) {
            $jcN71914 = \JR::caught($jxN71914);
            if (($jcN71914 instanceof \java\lang\Exception)) {
                $e = $jcN71914;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getUserHome()', $e);
            }
            return null;
            } else {
                throw $jxN71914;
            }
        }
    }
    public function getUserDir_0() {
        try {
            return \java\lang\System::getProperty_1('user.dir');
        } catch (\Throwable $jxN72152) {
            $jcN72152 = \JR::caught($jxN72152);
            if (($jcN72152 instanceof \java\lang\Exception)) {
                $e = $jcN72152;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getUserDir()', $e);
            }
            return null;
            } else {
                throw $jxN72152;
            }
        }
    }
    public function set_0() {
        try {
        } catch (\Throwable $jxN72390) {
            $jcN72390 = \JR::caught($jxN72390);
            if (($jcN72390 instanceof \java\lang\Exception)) {
                $e = $jcN72390;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'get()', $e);
            }
            } else {
                throw $jxN72390;
            }
        }
    }
    public function setVariable_2($var, $val) {
        try {
            $process = null;
            $operatingSystemInterface = \org\allbinary\logic\system\os\OperatingSystemFactory::getInstance_0()->getOperatingSystemInstance_0();
            $operatingSystems = \org\allbinary\logic\system\os\OperatingSystems::getInstance_0();
            $osName = $operatingSystemInterface->getName_0();
            $windowsCommand = ((('cmd.exe /c set' . \JR::s($var)) . '=') . \JR::s($val));
            if ((\JS::compareTo_1($osName, $operatingSystems->LINUX) == 0)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_0());
            } else if ((\JS::indexOf_1($osName, $operatingSystems->WINDOWS) >= 0)) {
                $process = \java\lang\Runtime::getRuntime_0()->exec_1($windowsCommand);
            } else if ((\JS::compareTo_1($osName, $operatingSystems->SOLARIS) == 0)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_0());
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_0());
            }
        } catch (\Throwable $jxN72586) {
            $jcN72586 = \JR::caught($jxN72586);
            if (($jcN72586 instanceof \java\lang\Exception)) {
                $e = $jcN72586;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setVariable()', $e);
            }
            } else {
                throw $jxN72586;
            }
        }
    }
}

\org\allbinary\logic\system\os\env\RuntimeEnvironmentVariables::jclinit();

