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
        } catch (\Throwable $jxN71188) {
            $jcN71188 = \JR::caught($jxN71188);
            if (($jcN71188 instanceof \java\lang\Exception)) {
                $e = $jcN71188;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'get()', $e);
            }
            return null;
            } else {
                throw $jxN71188;
            }
        }
    }
    public function getTempDir_0() {
        try {
            return \java\lang\System::getProperty_1('java.io.tmpdir');
        } catch (\Throwable $jxN72448) {
            $jcN72448 = \JR::caught($jxN72448);
            if (($jcN72448 instanceof \java\lang\Exception)) {
                $e = $jcN72448;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getTempDir()', $e);
            }
            return null;
            } else {
                throw $jxN72448;
            }
        }
    }
    public function getLibraryPath_0() {
        try {
            return \java\lang\System::getProperty_1('java.library.path');
        } catch (\Throwable $jxN72686) {
            $jcN72686 = \JR::caught($jxN72686);
            if (($jcN72686 instanceof \java\lang\Exception)) {
                $e = $jcN72686;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getLibraryPath()', $e);
            }
            return null;
            } else {
                throw $jxN72686;
            }
        }
    }
    public function getClassPath_0() {
        try {
            return \java\lang\System::getProperty_1('java.class.path');
        } catch (\Throwable $jxN72924) {
            $jcN72924 = \JR::caught($jxN72924);
            if (($jcN72924 instanceof \java\lang\Exception)) {
                $e = $jcN72924;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getClassPath()', $e);
            }
            return null;
            } else {
                throw $jxN72924;
            }
        }
    }
    public function updateLibraryPath_1($libPath) {
        try {
            $existingPath = $this->getLibraryPath_0();
            \java\lang\System::setProperty_2('java.library.path', ((\JR::s($libPath) . ':') . \JR::s($existingPath)));
        } catch (\Throwable $jxN73162) {
            $jcN73162 = \JR::caught($jxN73162);
            if (($jcN73162 instanceof \java\lang\Exception)) {
                $e = $jcN73162;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'updateLibraryPath()', $e);
            }
            } else {
                throw $jxN73162;
            }
        }
    }
    public function getUserHome_0() {
        try {
            return \java\lang\System::getProperty_1('user.home');
        } catch (\Throwable $jxN73481) {
            $jcN73481 = \JR::caught($jxN73481);
            if (($jcN73481 instanceof \java\lang\Exception)) {
                $e = $jcN73481;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getUserHome()', $e);
            }
            return null;
            } else {
                throw $jxN73481;
            }
        }
    }
    public function getUserDir_0() {
        try {
            return \java\lang\System::getProperty_1('user.dir');
        } catch (\Throwable $jxN73719) {
            $jcN73719 = \JR::caught($jxN73719);
            if (($jcN73719 instanceof \java\lang\Exception)) {
                $e = $jcN73719;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getUserDir()', $e);
            }
            return null;
            } else {
                throw $jxN73719;
            }
        }
    }
    public function set_0() {
        try {
        } catch (\Throwable $jxN73957) {
            $jcN73957 = \JR::caught($jxN73957);
            if (($jcN73957 instanceof \java\lang\Exception)) {
                $e = $jcN73957;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'get()', $e);
            }
            } else {
                throw $jxN73957;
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
        } catch (\Throwable $jxN74153) {
            $jcN74153 = \JR::caught($jxN74153);
            if (($jcN74153 instanceof \java\lang\Exception)) {
                $e = $jcN74153;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setVariable()', $e);
            }
            } else {
                throw $jxN74153;
            }
        }
    }
}

\org\allbinary\logic\system\os\env\RuntimeEnvironmentVariables::jclinit();

