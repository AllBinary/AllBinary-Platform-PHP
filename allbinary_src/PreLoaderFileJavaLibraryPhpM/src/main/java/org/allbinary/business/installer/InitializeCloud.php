<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\installer;

class InitializeCloud extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_InitializeCloud = false;
    public static $CLOUD = 'cloud/';
    public static $CLOUD_UPDATE = 'cloudupdate/';

    public static function jclinit() {
        if (self::$jci_InitializeCloud) {
            return;
        }
        self::$jci_InitializeCloud = true;
    }

    public function initFields_InitializeCloud() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InitializeCloud_0() {
        $this->jinit_Object_0();
        $this->initFields_InitializeCloud();
        return $this;
    }
    public function initialize_5($cloud, $overwriteNewer, $overwriteAll, $current, $total) {
        try {
            if (\org\allbinary\logic\io\AbIOSystem::getInstance_0()->isType_1('com.vobject.appengine.java.io')) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
                $stringBuffer->append_1($cloud);
                $stringBuffer->append_1(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->DATA_PATH);
                $path = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
                $realPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
                $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($path);
                $fileBasicArrayList = \org\allbinary\logic\io\file\directory\Directory::getInstance_0()->search_2($file, true);
                $size = $fileBasicArrayList->size_0();
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1('Searched: ');
                $stringBuffer->append_1($path->toFileSystemString_0());
                $stringBuffer->append_1(' BasicArrayList: ');
                $stringBuffer->appendint_1($size);
                $portion = \JR::i32(\JR::idiv($size, $total) + 1);
                $start = \JR::i32($portion * $current);
                $end = \JR::i32($start + $portion);
                if (($end > $size)) {
                    $end = $size;
                }
                $stringBuffer->append_1(' Section: ');
                $stringBuffer->appendint_1($start);
                $stringBuffer->append_1(' - ');
                $stringBuffer->appendint_1($end);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'initialize()');
                $nextFile = null;
                $index = $start;
                for (; ($index < $end); $index = \JR::i32($index + 1)) {
                    $nextFile = $fileBasicArrayList->get_1($index);
                    if ($nextFile->isDirectory_0()) {
                    } else {
                        \org\allbinary\logic\io\file\FileUtil::getInstance_0()->copyToCloud_6($nextFile, $path, $realPath, $cloud, $overwriteNewer, $overwriteAll);
                    }
                }
                $this->logUtil->putF_3('Copied Files To Cloud', $this, 'initialize()');
            }
            return true;
        } catch (\Throwable $jxN70315) {
            $jcN70315 = \JR::caught($jxN70315);
            if (($jcN70315 instanceof \java\lang\Exception)) {
                $e = $jcN70315;
            $this->logUtil->put_4('Unable to copy installer files into cloud', $this, 'initialize()', $e);
            return false;
            } else {
                throw $jxN70315;
            }
        }
    }
}

\org\allbinary\business\installer\InitializeCloud::jclinit();

