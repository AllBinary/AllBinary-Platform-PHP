<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class WeblisketFinder extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $subDirectory = null;
    public static $jci_WeblisketFinder = false;
    public static $instance = null;
    public static $KEY = 'installerdata.dat';

    public static function jclinit() {
        if (self::$jci_WeblisketFinder) {
            return;
        }
        self::$jci_WeblisketFinder = true;
        self::$instance = (new \org\allbinary\business\init\WeblisketFinder())->jinit_WeblisketFinder_0();
    }

    public function initFields_WeblisketFinder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->subDirectory = \org\allbinary\logic\io\file\directory\SubDirectory::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_WeblisketFinder_0() {
        $this->jinit_Object_0();
        $this->initFields_WeblisketFinder();
        return $this;
    }
    public function findAll_1($path) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'findAll');
            return $this->subDirectory->search_2(self::$KEY, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
        } catch (\Throwable $jxN70408) {
            $jcN70408 = \JR::caught($jxN70408);
            if (($jcN70408 instanceof \java\lang\Exception)) {
                $e = $jcN70408;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'findAll', $e);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'findAll', $e);
            }
            return null;
            } else {
                throw $jxN70408;
            }
        }
    }
    public function getInstallationPath_1($file) {
        try {
            $filePath = $file->getPath_0();
            $end = \JS::indexOf_1($filePath, self::$KEY);
            if (($end < 0)) {
                return null;
            }
            return \JS::substring_2($filePath, 0, $end);
        } catch (\Throwable $jxN70819) {
            $jcN70819 = \JR::caught($jxN70819);
            if (($jcN70819 instanceof \java\lang\Exception)) {
                $e = $jcN70819;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstallationPath', $e);
            }
            return null;
            } else {
                throw $jxN70819;
            }
        }
    }
    public static function main_1($args) {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $vector = \org\allbinary\business\init\WeblisketFinder::getInstance_0()->findAll_1($stringUtil->EMPTY_STRING);
        \java\lang\System::$out->println_1($vector->size_0());
    }
}

\org\allbinary\business\init\WeblisketFinder::jclinit();

