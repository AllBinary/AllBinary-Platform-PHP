<?php
// Generated Code Do Not Modify
namespace org\allbinary\system;

class Memory extends \java\lang\Object_ {
    public static $jci_Memory = false;

    public static function jclinit() {
        if (self::$jci_Memory) {
            return;
        }
        self::$jci_Memory = true;
    }

    public function initFields_Memory() {
        return $this;
    }

    public function jinit_Memory_0() {
        $this->jinit_Object_0();
        $this->initFields_Memory();
        return $this;
    }
    public static function getInfo_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $maxUtilizedMemoryAvailable = \java\lang\Runtime::getRuntime_0()->maxMemory_0();
        $memoryUsed = \java\lang\Runtime::getRuntime_0()->totalMemory_0();
        $stringBuffer->append_1('APK Memory: Available: ');
        $stringBuffer->appendlong_1($maxUtilizedMemoryAvailable);
        $stringBuffer->append_1('/');
        $stringBuffer->appendlong_1(\java\lang\Runtime::getRuntime_0()->maxMemory_0());
        $stringBuffer->append_1(' Used: ');
        $stringBuffer->appendlong_1($memoryUsed);
        $stringBuffer->append_1(' Free: ');
        $stringBuffer->appendlong_1(\JR::lsub($maxUtilizedMemoryAvailable, $memoryUsed));
        $stringBuffer->append_1('/');
        $stringBuffer->appendlong_1(\JR::lsub(\java\lang\Runtime::getRuntime_0()->maxMemory_0(), $memoryUsed));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\system\Memory::jclinit();

