<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class BufferedImageUtil2 extends \java\lang\Object_ {
    public $imageUtil = null;
    public static $jci_BufferedImageUtil2 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BufferedImageUtil2) {
            return;
        }
        self::$jci_BufferedImageUtil2 = true;
        self::$instance = (new \org\allbinary\media\image\BufferedImageUtil2())->jinit_BufferedImageUtil2_0();
    }

    public function initFields_BufferedImageUtil2() {
        $this->imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        return $this;
    }

    public function jinit_BufferedImageUtil2_0() {
        $this->jinit_Object_0();
        $this->initFields_BufferedImageUtil2();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createSpriteImage_1($bufferedImageArray) {
        $columns = \count($bufferedImageArray);
        $max = $columns;
        $rows = 0;
        if ((\count($bufferedImageArray) < $columns)) {
            $columns = \count($bufferedImageArray);
        }
        $rows = (\JR::idiv(\count($bufferedImageArray), $columns));
        if ((\JR::irem(\count($bufferedImageArray), $columns) != 0)) {
            $rows = \JR::i32($rows + 1);
        }
        $bufferedImage = $this->imageUtil->create_2(\JR::arith('MULTIPLY', $bufferedImageArray[0]->getWidth_1(null), $columns), \JR::arith('MULTIPLY', $bufferedImageArray[0]->getHeight_1(null), $rows));
        $g = $bufferedImage->createGraphics_0();
        $columnIndex = 0;
        $rowIndex = 0;
        $index = 0;
        for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
            if (((\JR::idiv($index, $max) != 0) && (\JR::irem($index, $max) == 0))) {
                $rowIndex = \JR::i32($rowIndex + 1);
                $columnIndex = 0;
            }
            $g->drawImage_6($bufferedImageArray[$index], \JR::arith('MULTIPLY', $bufferedImageArray[$index]->getWidth_1(null), $columnIndex), \JR::arith('MULTIPLY', $bufferedImageArray[$index]->getHeight_1(null), $rowIndex), $bufferedImageArray[$index]->getWidth_1(null), $bufferedImageArray[$index]->getHeight_1(null), null);
            $columnIndex = \JR::i32($columnIndex + 1);
        }
        $g->dispose_0();
        return $bufferedImage;
    }
}

\org\allbinary\media\image\BufferedImageUtil2::jclinit();

