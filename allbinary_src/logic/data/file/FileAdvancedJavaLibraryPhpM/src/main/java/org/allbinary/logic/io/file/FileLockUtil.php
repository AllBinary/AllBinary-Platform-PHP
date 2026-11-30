<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileLockUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_FileLockUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileLockUtil) {
            return;
        }
        self::$jci_FileLockUtil = true;
        self::$instance = (new \org\allbinary\logic\io\file\FileLockUtil())->jinit_FileLockUtil_0();
    }

    public function initFields_FileLockUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FileLockUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_FileLockUtil();
        return $this;
    }
    public function getAll_2($vector, $isReturnOnFailure) {
        $fileLockVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $file = $vector->get_1($index);
            $fileLock = $this->getLock_1($file);
            if (($fileLock !== null)) {
                $this->logUtil->putF_3(('File Lock Obtained: ' . \JR::s($file->getAbsolutePath_0())), $this, 'getAll');
                $fileLockVector->add_1($fileLock);
            } else if ($isReturnOnFailure) {
                $this->logUtil->putF_3(('Total Locks Obtained: ' . ($fileLockVector->size_0())), $this, 'getAll');
                return $fileLockVector;
            }
        }
        $this->logUtil->putF_3(('Total Locks Obtained: ' . ($fileLockVector->size_0())), $this, 'getAll');
        return $fileLockVector;
    }
    public function getAllPossible_1($vector) {
        return $this->getAll_2($vector, false);
    }
    public function getAllOrNone_1($vector) {
        $fileLockVector = $this->getAll_2($vector, true);
        if (($vector->size_0() != $fileLockVector->size_0())) {
            return (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        } else {
            return $fileLockVector;
        }
    }
    public function getLock_1_AbFile($file) {
        try {
            return $this->getLock_1(\org\allbinary\logic\io\AbFileOutputStream::createFromAbFileAppend_2($file, true));
        } catch (\Throwable $jxN70364) {
            $jcN70364 = \JR::caught($jxN70364);
            if (($jcN70364 instanceof \java\lang\Exception)) {
                $e = $jcN70364;
            $this->logUtil->put_4('Exception returns null', $this, 'getLock', $e);
            return null;
            } else {
                throw $jxN70364;
            }
        } finally {
        }
    }
    public function getLock_1_AbFileOutputStream($fileOutputStream) {
        try {
            $fileLock = $this->getLock_1($fileOutputStream->getChannel_0());
            return $fileLock;
        } catch (\Throwable $jxN70572) {
            $jcN70572 = \JR::caught($jxN70572);
            if (($jcN70572 instanceof \java\lang\Exception)) {
                $e = $jcN70572;
            $this->logUtil->put_4('Exception returns null', $this, 'getLock', $e);
            return null;
            } else {
                throw $jxN70572;
            }
        } finally {
            $this->logUtil->putF_3('Finally - Closing FileOutputStream', $this, 'getLock');
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($fileOutputStream);
        }
    }
    public function getLock_1_FileChannel($fileChannel) {
        try {
            $fileLock = $fileChannel->tryLock_0();
            return $fileLock;
        } catch (\Throwable $jxN70880) {
            $jcN70880 = \JR::caught($jxN70880);
            if (($jcN70880 instanceof \java\lang\Exception)) {
                $e = $jcN70880;
            $this->logUtil->put_4('Exception returns null', $this, 'getLock', $e);
            return null;
            } else {
                throw $jxN70880;
            }
        } finally {
            $this->logUtil->putF_3('Finally - Closing FileChannel', $this, 'getLock');
            $fileChannel->close_0();
        }
    }
    public function getLock_1($a1) {
        if (\JR::isA($a1, 'AbFile')) {
            return $this->getLock_1_AbFile($a1);
        }
        if (\JR::isA($a1, 'AbFileOutputStream')) {
            return $this->getLock_1_AbFileOutputStream($a1);
        }
        if (\JR::isA($a1, 'FileChannel')) {
            return $this->getLock_1_FileChannel($a1);
        }
        return $this->getLock_1_AbFile($a1);
    }
}

\org\allbinary\logic\io\file\FileLockUtil::jclinit();

