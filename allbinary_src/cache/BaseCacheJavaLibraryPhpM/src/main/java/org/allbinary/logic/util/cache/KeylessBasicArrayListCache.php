<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class KeylessBasicArrayListCache extends \org\allbinary\logic\util\cache\IndexedBasicArrayListCache {
    public $logUtil = null;
    public $basicArrayListUtil = null;
    public static $jci_KeylessBasicArrayListCache = false;

    public static function jclinit() {
        if (self::$jci_KeylessBasicArrayListCache) {
            return;
        }
        self::$jci_KeylessBasicArrayListCache = true;
    }

    public function initFields_KeylessBasicArrayListCache() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        return $this;
    }
    public function jinit_KeylessBasicArrayListCache_0() {
        $this->jinit_IndexedBasicArrayListCache_0();
        $this->initFields_KeylessBasicArrayListCache();
        return $this;
    }
    public function get_0() {
        try {
            if (($this->index >= $this->list->size_0())) {
                $this->addDefault_0();
            }
            $list = $this->getAt_1(\JR::postInc($this->index, +1, ''));
            return $list;
        } catch (\Throwable $jxN68063) {
            $jcN68063 = \JR::caught($jxN68063);
            if (($jcN68063 instanceof \java\lang\Exception)) {
                $e = $jcN68063;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET, $e);
            return $this->basicArrayListUtil->getImmutableInstance_0();
            } else {
                throw $jxN68063;
            }
        }
    }
    public function clear_0() {
        parent::clear_0();
        $basicArrayList = null;
        $index = \JR::i32($this->list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $basicArrayList = ($this->list->objectArray[$index]);
            $basicArrayList->clear_0();
        }
    }
    public function log_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('S: ');
        $stringBuffer->appendint_1($this->list->size_0());
        $S_LABEL = ' s: ';
        $basicArrayList = null;
        $index = \JR::i32($this->list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $stringBuffer->append_1($S_LABEL);
            $basicArrayList = ($this->list->objectArray[$index]);
            $stringBuffer->appendint_1($basicArrayList->size_0());
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\util\cache\KeylessBasicArrayListCache::jclinit();

