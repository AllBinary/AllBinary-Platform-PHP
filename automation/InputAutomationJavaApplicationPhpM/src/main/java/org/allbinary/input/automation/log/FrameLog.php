<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\log;

class FrameLog extends \java\lang\Object_ {
    public $frame = null;
    public $infoStringBuffer = null;
    public $actionsStringBuffer = null;
    public static $jci_FrameLog = false;
    public static $frameBytes = null;
    public static $info = null;
    public static $actions = null;

    public static function jclinit() {
        if (self::$jci_FrameLog) {
            return;
        }
        self::$jci_FrameLog = true;
        self::$frameBytes = \JS::getBytes_0(\JR::newString('Frame: '));
        self::$info = \JS::getBytes_0(\JR::newString("Info: \n"));
        self::$actions = \JS::getBytes_0(\JR::newString("Actions: \n"));
    }

    public function initFields_FrameLog() {
        $this->infoStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->actionsStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        return $this;
    }
    public function jinit_FrameLog_1($frame) {
        $this->jinit_Object_0();
        $this->initFields_FrameLog();
        $this->frame = $frame;
        return $this;
    }
    public function addInfo_1($infoString) {
        $this->infoStringBuffer->append_1($infoString);
    }
    public function addActions_1($vectorOfStrings) {
        $size = $vectorOfStrings->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->addAction_1($vectorOfStrings->get_1($index));
        }
    }
    public function addAction_1($action) {
        $this->actionsStringBuffer->append_1($action);
        $this->actionsStringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
    }
    public function write_0() {
        $filePathStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer->append_1(\org\allbinary\input\automation\ImageOutputData::$SAVE_PATH);
        $filePathStringBuffer->append_1(\org\allbinary\logic\java\number\LongUtil::fillIn_1(\JN::toString_0($this->frame)));
        $filePathStringBuffer->append_1('.txt');
        $filePath = $filePathStringBuffer->toString_0();
        $fileOutputStream = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1((new \java\io\File())->jinit_File_1($filePath));
        $fileOutputStream->write_1(self::$frameBytes);
        $fileOutputStream->write_1(\JS::getBytes_0(\JN::toString_0($this->getFrame_0())));
        $fileOutputStream->write_1(10);
        $fileOutputStream->write_1(self::$info);
        $fileOutputStream->write_1(\JS::getBytes_0($this->infoStringBuffer->toString_0()));
        $fileOutputStream->write_1(10);
        $fileOutputStream->write_1(self::$actions);
        $fileOutputStream->write_1(\JS::getBytes_0($this->actionsStringBuffer->toString_0()));
        $fileOutputStream->close_0();
    }
    public function getFrame_0() {
        return $this->frame;
    }
}

\org\allbinary\input\automation\log\FrameLog::jclinit();

