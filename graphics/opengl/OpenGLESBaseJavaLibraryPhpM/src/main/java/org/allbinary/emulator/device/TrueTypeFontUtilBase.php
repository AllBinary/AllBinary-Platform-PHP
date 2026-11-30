<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator\device;

class TrueTypeFontUtilBase extends \java\lang\Object_ {
    public $shortPattern = null;
    public $patternAsBytes = null;
    public $pattern = null;
    public $charArray = null;
    public $_characterWidth = null;
    public $characterArray = null;
    public $size = 0;
    public $lastCapIndex = 0;
    public $currentFont = null;
    public $scale = 0;
    public $CELLS_PER_ROW = 0;
    public $fontSize = 0;
    public $baseCharWidth = 0;
    public $cellSize = 0;
    public $textureSize = 0;
    public $actualCellsPerRow = 0;
    public static $jci_TrueTypeFontUtilBase = false;

    public static function jclinit() {
        if (self::$jci_TrueTypeFontUtilBase) {
            return;
        }
        self::$jci_TrueTypeFontUtilBase = true;
    }

    public function initFields_TrueTypeFontUtilBase() {
        $this->patternAsBytes = \JR::arr([32, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 65, 66, 32, 32, 32, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 32, 32, 32, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, 97, 98, 32, 32, 32, 99, 100, 101, 102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 32, 32, 32, 112, 113, 114, 115, 116, 117, 118, 119, 120, 121, 122, 46, 63, 32, 32, 32, 33, 36, 37, 96, \JR::i8(-62), \JR::i8(-84), \JR::i8(-62), \JR::i8(-84), 34, \JR::i8(-62), \JR::i8(-93), \JR::i8(-62), \JR::i8(-93), 94, 38, 42, 40, 32, 32, 32, 41, 95, 43, 45, 61, 91, 93, 123, 125, 59, 39, 35, 58, 32, 32, 32, 64, 126, 44, 47, 60, 62, 92, 124, \JR::i8(-62), \JR::i8(-82), \JR::i8(-62), \JR::i8(-82), \JR::i8(-62), \JR::i8(-87), \JR::i8(-62), \JR::i8(-87)]);
        $this->pattern = \JR::newString($this->patternAsBytes);
        $this->charArray = \JR::arr([0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x6f, 0x50, 0x56, 0x6b, 0x51, 0x52, 0x5a, 0x6a, 0x5c, 0x60, 0x5b, 0x62, 0x72, 0x63, 0x4b, 0x73, 0x1, 0x2, 0x3, 0x4, 0x5, 0x6, 0x7, 0x8, 0x9, 0xa, 0x6c, 0x69, 0x74, 0x64, 0x75, 0x4c, 0x70, 0xb, 0xc, 0x10, 0x11, 0x12, 0x13, 0x14, 0x15, 0x16, 0x17, 0x18, 0x19, 0x1a, 0x1b, 0x1c, 0x20, 0x21, 0x22, 0x23, 0x24, 0x25, 0x26, 0x27, 0x28, 0x29, 0x2a, 0x65, 0x76, 0x66, 0x59, 0x61, 0x53, 0x2b, 0x2c, 0x30, 0x31, 0x32, 0x33, 0x34, 0x35, 0x36, 0x37, 0x38, 0x39, 0x3a, 0x3b, 0x3c, 0x40, 0x41, 0x42, 0x43, 0x44, 0x45, 0x46, 0x47, 0x48, 0x49, 0x4a, 0x67, 0x77, 0x68, 0x71, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x58, 0x0, 0x0, 0x0, 0x0, 0x0, 0x7b, 0x0, 0x0, 0x55, 0x0, 0x79, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0, 0x0]);
        $this->_characterWidth = \JR::newArray(\JS::length_0($this->pattern), 0);
        $this->characterArray = \JR::newArray(1, 0);
        $this->size = \JS::length_0($this->pattern);
        $this->lastCapIndex = \JS::indexOf_1($this->pattern, 90);
        $this->currentFont = \javax\microedition\lcdui\Font::getDefaultFont_0();
        return $this;
    }
    public function jinit_TrueTypeFontUtilBase_1($scale) {
        $this->jinit_Object_0();
        $this->initFields_TrueTypeFontUtilBase();
        $shortPattern = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        if (\org\allbinary\AvianUtil::isAvian_0()) {
            $shortPatterAsByteArray = \JR::arr([32, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, 97, 98, 99, 100, 101, 102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120, 121, 122, 46, 63, 33, 36, 37, 96, \JR::i8(-62), \JR::i8(-84), \JR::i8(-62), \JR::i8(-84), 34, \JR::i8(-62), \JR::i8(-93), \JR::i8(-62), \JR::i8(-93), 94, 38, 42, 40, 41, 95, 43, 45, 61, 91, 93, 123, 125, 59, 39, 35, 58, 64, 126, 44, 47, 60, 62, 92, 124, \JR::i8(-62), \JR::i8(-82), \JR::i8(-62), \JR::i8(-82), \JR::i8(-62), \JR::i8(-87), \JR::i8(-62), \JR::i8(-87)]);
            $shortPattern = \JR::newString($shortPatterAsByteArray);
        } else {
            $shortPatterAsByteArray = \JR::arr([32, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 65, 66, 67, 68, 69, 70, 71, 72, 73, 74, 75, 76, 77, 78, 79, 80, 81, 82, 83, 84, 85, 86, 87, 88, 89, 90, 97, 98, 99, 100, 101, 102, 103, 104, 105, 106, 107, 108, 109, 110, 111, 112, 113, 114, 115, 116, 117, 118, 119, 120, 121, 122, 46, 63, 33, 36, 37, 96, \JR::i8(-62), \JR::i8(-84), 34, \JR::i8(-62), \JR::i8(-93), 94, 38, 42, 40, 41, 95, 43, 45, 61, 91, 93, 123, 125, 59, 39, 35, 58, 64, 126, 44, 47, 60, 62, 92, 124, \JR::i8(-62), \JR::i8(-82), \JR::i8(-62), \JR::i8(-87)]);
            $shortPattern = \JR::newString($shortPatterAsByteArray);
        }
        $this->shortPattern = $shortPattern;
        $this->scale = $scale;
        $this->CELLS_PER_ROW = 16;
        $this->fontSize = \JR::i32((\JR::i32(20 + 6)) * $this->scale);
        $this->baseCharWidth = \JR::i32($this->fontSize + (\JR::i32(6 * $this->scale)));
        $this->cellSize = \JR::i32($this->fontSize + (\JR::i32(6 * $this->scale)));
        $this->textureSize = $this->getAsTextureSize_1(\JR::i32($this->CELLS_PER_ROW * $this->cellSize));
        $this->actualCellsPerRow = \JR::idiv($this->textureSize, $this->cellSize);
        return $this;
    }
    public function getAsTextureSize_1($textureSize) {
        if (($textureSize <= 64)) {
            $textureSize = 64;
        } else if (($textureSize <= 128)) {
            $textureSize = 128;
        } else if (($textureSize <= 256)) {
            $textureSize = 256;
        } else if (($textureSize <= 512)) {
            $textureSize = 512;
        } else if (($textureSize <= 1024)) {
            $textureSize = 1024;
        }
        return $textureSize;
    }
    public function getCellSize_1($cellSize) {
        if (($cellSize <= 16)) {
            $cellSize = 16;
        } else if (($cellSize <= 32)) {
            $cellSize = 32;
        } else if (($cellSize <= 64)) {
            $cellSize = 64;
        } else if (($cellSize <= 128)) {
            $cellSize = 128;
        } else if (($cellSize <= 256)) {
            $cellSize = 256;
        }
        return $cellSize;
    }
    public function getYOffset_0() {
        return (\JR::i32((\JR::i32($this->scale - 1)) * $this->cellSize));
    }
}

\org\allbinary\emulator\device\TrueTypeFontUtilBase::jclinit();

