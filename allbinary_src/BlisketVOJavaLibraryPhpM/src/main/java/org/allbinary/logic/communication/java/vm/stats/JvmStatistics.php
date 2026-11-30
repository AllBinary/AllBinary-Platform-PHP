<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\java\vm\stats;

class JvmStatistics extends \java\lang\Object_ {
    public $runtime = null;
    public static $jci_JvmStatistics = false;

    public static function jclinit() {
        if (self::$jci_JvmStatistics) {
            return;
        }
        self::$jci_JvmStatistics = true;
    }

    public function initFields_JvmStatistics() {
        return $this;
    }
    public function jinit_JvmStatistics_0() {
        $this->jinit_Object_0();
        $this->initFields_JvmStatistics();
        $this->runtime = \java\lang\Runtime::getRuntime_0();
        return $this;
    }
    public function getFreeMemoryBytes_0() {
        return $this->runtime->freeMemory_0();
    }
    public function getFreeMemoryKilobytes_0() {
        return \JR::ldiv($this->getFreeMemoryBytes_0(), 1024);
    }
    public function getFreeMemoryMegabytes_0() {
        return \JR::ldiv($this->getFreeMemoryKilobytes_0(), 1024);
    }
    public function getMaxMemoryBytes_0() {
        return $this->runtime->maxMemory_0();
    }
    public function getMaxMemoryKilobytes_0() {
        return \JR::ldiv($this->getMaxMemoryBytes_0(), 1024);
    }
    public function getMaxMemoryMegabytes_0() {
        return \JR::ldiv($this->getMaxMemoryKilobytes_0(), 1024);
    }
    public function getTotalMemoryBytes_0() {
        return $this->runtime->totalMemory_0();
    }
    public function getTotalMemoryKilobytes_0() {
        return \JR::ldiv($this->getTotalMemoryBytes_0(), 1024);
    }
    public function getTotalMemoryMegabytes_0() {
        return \JR::ldiv($this->getTotalMemoryKilobytes_0(), 1024);
    }
    public function getFreeMemoryBytesLong_0() {
        return \JR::box('Long', $this->getFreeMemoryBytes_0());
    }
    public function getFreeMemoryKilobytesLong_0() {
        return \JR::box('Long', $this->getFreeMemoryKilobytes_0());
    }
    public function getFreeMemoryMegabytesLong_0() {
        return \JR::box('Long', $this->getFreeMemoryMegabytes_0());
    }
    public function getMaxMemoryBytesLong_0() {
        return \JR::box('Long', $this->getMaxMemoryBytes_0());
    }
    public function getMaxMemoryKilobytesLong_0() {
        return \JR::box('Long', $this->getMaxMemoryKilobytes_0());
    }
    public function getMaxMemoryMegabytesLong_0() {
        return \JR::box('Long', $this->getMaxMemoryMegabytes_0());
    }
    public function getTotalMemoryBytesLong_0() {
        return \JR::box('Long', $this->getTotalMemoryBytes_0());
    }
    public function getTotalMemoryKilobytesLong_0() {
        return \JR::box('Long', $this->getTotalMemoryKilobytes_0());
    }
    public function getTotalMemoryMegabytesLong_0() {
        return \JR::box('Long', $this->getTotalMemoryMegabytes_0());
    }
    public function getFreeMemoryBytesString_0() {
        return \JN::toString_0($this->getFreeMemoryBytesLong_0());
    }
    public function getFreeMemoryKilobytesString_0() {
        return \JN::toString_0($this->getFreeMemoryKilobytesLong_0());
    }
    public function getFreeMemoryMegabytesString_0() {
        return \JN::toString_0($this->getFreeMemoryMegabytesLong_0());
    }
    public function getMaxMemoryBytesString_0() {
        return \JN::toString_0($this->getMaxMemoryBytesLong_0());
    }
    public function getMaxMemoryKilobytesString_0() {
        return \JN::toString_0($this->getMaxMemoryKilobytesLong_0());
    }
    public function getMaxMemoryMegabytesString_0() {
        return \JN::toString_0($this->getMaxMemoryMegabytesLong_0());
    }
    public function getTotalMemoryBytesString_0() {
        return \JN::toString_0($this->getTotalMemoryBytesLong_0());
    }
    public function getTotalMemoryKilobytesString_0() {
        return \JN::toString_0($this->getTotalMemoryKilobytesLong_0());
    }
    public function getTotalMemoryMegabytesString_0() {
        return \JN::toString_0($this->getTotalMemoryMegabytesLong_0());
    }
    public function getNumberOfThreads_0() {
        return \java\lang\Thread::activeCount_0();
    }
    public function getNumberOfThreadsLong_0() {
        return \JR::box('Long', $this->getNumberOfThreads_0());
    }
    public function getNumberOfThreadsString_0() {
        return \JN::toString_0($this->getNumberOfThreadsLong_0());
    }
    public function collectGarbage_0() {
        $this->runtime->gc_0();
    }
}

\org\allbinary\logic\communication\java\vm\stats\JvmStatistics::jclinit();

