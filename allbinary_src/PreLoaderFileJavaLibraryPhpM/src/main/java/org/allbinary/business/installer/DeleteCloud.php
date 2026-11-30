<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\installer;

class DeleteCloud extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_DeleteCloud = false;

    public static function jclinit() {
        if (self::$jci_DeleteCloud) {
            return;
        }
        self::$jci_DeleteCloud = true;
    }

    public function initFields_DeleteCloud() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DeleteCloud_0() {
        $this->jinit_Object_0();
        $this->initFields_DeleteCloud();
        return $this;
    }
    public function delete_3($prePath, $current, $total) {
        try {
            if (\org\allbinary\logic\io\AbIOSystem::getInstance_0()->isType_1('com.vobject.appengine.java.io')) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
                $stringBuffer->append_1($prePath);
                $path = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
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
                    try {
                        if ((\JS::indexOf_1($nextFile->getPath_0(), \org\allbinary\logic\communication\http\file\upload\FileUploadData::getInstance_0()->FILE) < 0)) {
                            $nextFile->delete_0();
                        }
                    } catch (\Throwable $jxN70351) {
                        $jcN70351 = \JR::caught($jxN70351);
                        if (($jcN70351 instanceof \java\lang\Exception)) {
                            $e = $jcN70351;
                        } else {
                            throw $jxN70351;
                        }
                    }
                }
                $this->logUtil->putF_3('Deleted Files From Cloud', $this, 'initialize()');
            }
            return true;
        } catch (\Throwable $jxN69301) {
            $jcN69301 = \JR::caught($jxN69301);
            if (($jcN69301 instanceof \java\lang\Exception)) {
                $e = $jcN69301;
            $this->logUtil->put_4('Unable to copy installer files into cloud', $this, 'initialize()', $e);
            return false;
            } else {
                throw $jxN69301;
            }
        }
    }
}

\org\allbinary\business\installer\DeleteCloud::jclinit();

