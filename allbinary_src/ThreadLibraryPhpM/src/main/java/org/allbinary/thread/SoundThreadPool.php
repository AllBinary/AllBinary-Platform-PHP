<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class SoundThreadPool extends \java\lang\Object_ {
    public static $jci_SoundThreadPool = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SoundThreadPool) {
            return;
        }
        self::$jci_SoundThreadPool = true;
        self::$instance = (new \org\allbinary\thread\ThreadPool())->jinit_ThreadPool_3('Sound', 1, \org\allbinary\thread\ThreadPool::$NORMAL_PRIORITY);
    }

    public function initFields_SoundThreadPool() {
        return $this;
    }

    public function jinit_SoundThreadPool_0() {
        $this->jinit_Object_0();
        $this->initFields_SoundThreadPool();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\thread\SoundThreadPool::jclinit();

