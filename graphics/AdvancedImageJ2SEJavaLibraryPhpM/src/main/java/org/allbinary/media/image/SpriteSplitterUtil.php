<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class SpriteSplitterUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonSeps = null;
    public $commonStrings = null;
    public $ANIMATIONS_LABELS = null;
    public $DIRECTIONAL_ANIMATIONS = null;
    public $HORIZONTAL_ANIMATIONS = null;
    public $HORIZONTAL_SPRITE = null;
    public $ROW_NAME = null;
    public $_ROW = null;
    public static $jci_SpriteSplitterUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterUtil) {
            return;
        }
        self::$jci_SpriteSplitterUtil = true;
        self::$instance = (new \org\allbinary\media\image\SpriteSplitterUtil())->jinit_SpriteSplitterUtil_0();
    }

    public function initFields_SpriteSplitterUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->ANIMATIONS_LABELS = \JR::arr(['Row Total:', 'Column Total:', 'Column Total:', 'Row Total:', 'Column Total:', 'Row Total:']);
        $this->DIRECTIONAL_ANIMATIONS = 'Directional DLRU';
        $this->HORIZONTAL_ANIMATIONS = 'Horizontal Animations';
        $this->HORIZONTAL_SPRITE = 'Horizontal A=R=Y F=C=X';
        $this->ROW_NAME = \JR::arr(['idle', 'walk', 'attack', 'defeat']);
        $this->_ROW = '_row';
        return $this;
    }

    public function jinit_SpriteSplitterUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_SpriteSplitterUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_9($imageProcessorInput, $totalFrames, $totalAnimations, $widthReduction, $heightReduction, $increaseWidth, $increaseHeight, $spriteType, $visitor) {
        $bufferedImage = null;
        $generatedBufferedImageArray = null;
        $bufferedImageArray = $imageProcessorInput->getBufferedImageArray_0();
        $index = 0;
        for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
            $bufferedImage = $bufferedImageArray[$index];
            $this->logUtil->putF_3($spriteType, $this, $this->commonStrings->RUN);
            if (($spriteType === $this->HORIZONTAL_SPRITE)) {
                $cellHeight = \JR::div($bufferedImage->getHeight_0(), $totalAnimations);
                $cellWidth = \JR::div($bufferedImage->getWidth_0(), $totalFrames);
                $columns = $totalFrames;
                $rows = $totalAnimations;
                $generatedBufferedImageArray = \JR::newArray2($rows, $columns, null);
                $this->logUtil->putF_3(((('Processing Individual Cells columns: ' . ($columns)) . ' rows: ') . ($rows)), $this, $this->commonStrings->RUN);
                $this->logUtil->putF_3(((('Processing Individual Cells cellHeight: ' . ($cellHeight)) . ' cellWidth: ') . ($cellWidth)), $this, $this->commonStrings->RUN);
                $imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
                $nameEnding = null;
                $x = 0;
                $y = 0;
                $index2 = 0;
                for (; ($index2 < $rows); $index2 = \JR::i32($index2 + 1)) {
                    $y = \JR::i32($cellHeight * $index2);
                    $index3 = 0;
                    for (; ($index3 < $columns); $index3 = \JR::i32($index3 + 1)) {
                        $x = \JR::i32($cellWidth * $index3);
                        $generatedBufferedImageArray[$index2][$index3] = $bufferedImage->getSubimage_4(\JR::i32($x + $widthReduction), \JR::i32($y + $heightReduction), \JR::i32($cellWidth - (\JR::i32($widthReduction * 2))), \JR::i32($cellHeight - (\JR::i32($heightReduction * 2))));
                        if ((($increaseWidth != 0) || ($increaseHeight != 0))) {
                            $generatedBufferedImageArray[$index2][$index3] = $imageUtil->createBufferedImageAllowTranslate_5($generatedBufferedImageArray[$index2][$index3], \JR::i32($cellWidth + $increaseWidth), \JR::i32($cellHeight + $increaseHeight), false, true);
                        }
                        $nameEnding = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->appendint_1($index2)->append_1($this->commonSeps->UNDERSCORE)->appendint_1($index3)->toString_0();
                        $visitor->visit_3($generatedBufferedImageArray[$index2][$index3], $nameEnding, $index);
                    }
                }
                $this->logUtil->putF_3('Processing Rows from Cells', $this, $this->commonStrings->RUN);
                $imageUnifierProperties = (new \org\allbinary\media\image\ImageUnifierProperties())->jinit_ImageUnifierProperties_0();
                $imageUnifierProperties->setRows_1(\java\lang\Integer::valueOf_1(1));
                $imageUnifierProperties->setColumns_1(\java\lang\Integer::valueOf_1($columns));
                $imageUnifierCell = (new \org\allbinary\media\image\ImageUnifierCell())->jinit_ImageUnifierCell_2(\java\lang\Integer::valueOf_1(\JR::i32($cellWidth - (\JR::i32(2 * $widthReduction)))), \java\lang\Integer::valueOf_1(\JR::i32($cellHeight - (\JR::i32(2 * $heightReduction)))));
                $imageUnifierProperties->setImageUnifierCell_1($imageUnifierCell);
                $index2 = 0;
                for (; ($index2 < $rows); $index2 = \JR::i32($index2 + 1)) {
                    $y = \JR::i32($cellHeight * $index2);
                    $tempBufferedImageArray = \JR::newArray($columns, null);
                    $index3 = 0;
                    for (; ($index3 < $columns); $index3 = \JR::i32($index3 + 1)) {
                        $tempBufferedImageArray[$index3] = $generatedBufferedImageArray[$index2][$index3];
                        $nameEnding = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->appendint_1($index2)->append_1($this->commonSeps->UNDERSCORE)->appendint_1(1)->append_1($this->_ROW)->toString_0();
                    }
                    $generatedBufferedImage = \org\allbinary\media\image\ImageUnifierUtil::getInstance_0()->getImage_2($tempBufferedImageArray, $imageUnifierProperties);
                    $visitor->visit_3($generatedBufferedImage, $nameEnding, $index);
                }
            } else if (($spriteType === $this->HORIZONTAL_ANIMATIONS)) {
            } else if (($spriteType === $this->DIRECTIONAL_ANIMATIONS)) {
                $totalFrames2 = 4;
                $cellHeight = \JR::div($bufferedImage->getHeight_0(), $totalFrames2);
                $cellWidth = \JR::div($bufferedImage->getWidth_0(), $totalAnimations);
                $columns = $totalAnimations;
                $rows = $totalFrames2;
                $generatedBufferedImageArray = \JR::newArray2($rows, $columns, null);
                $this->logUtil->putF_3('Processing Individual Cells for each Direction', $this, $this->commonStrings->RUN);
                $nameEnding = null;
                $x = 0;
                $y = 0;
                $index2 = 0;
                for (; ($index2 < $rows); $index2 = \JR::i32($index2 + 1)) {
                    $y = \JR::i32($cellHeight * $index2);
                    $index3 = 0;
                    for (; ($index3 < $columns); $index3 = \JR::i32($index3 + 1)) {
                        $x = \JR::i32($cellWidth * $index3);
                        $generatedBufferedImageArray[$index2][$index3] = $bufferedImage->getSubimage_4(\JR::i32($x + $widthReduction), \JR::i32($y + $heightReduction), \JR::i32($cellWidth - (\JR::i32($widthReduction * 2))), \JR::i32($cellHeight - (\JR::i32($heightReduction * 2))));
                        if ((($increaseWidth != 0) || ($increaseHeight != 0))) {
                            $generatedBufferedImageArray[$index2][$index3] = \org\allbinary\media\image\ImageUtil::getInstance_0()->createBufferedImageAllowTranslate_5($generatedBufferedImageArray[$index2][$index3], \JR::i32($cellWidth + $increaseWidth), \JR::i32($cellHeight + $increaseHeight), false, true);
                        }
                        $nameEnding = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->DIRECTION_NAME[$index2])->append_1($this->commonSeps->UNDERSCORE)->appendint_1($index3)->toString_0();
                        $visitor->visit_3($generatedBufferedImageArray[$index2][$index3], $nameEnding, $index);
                    }
                }
                $imageUnifierProperties = (new \org\allbinary\media\image\ImageUnifierProperties())->jinit_ImageUnifierProperties_0();
                $imageUnifierProperties->setRows_1(\java\lang\Integer::valueOf_1(1));
                $imageUnifierProperties->setColumns_1(\java\lang\Integer::valueOf_1($columns));
                $imageUnifierCell = (new \org\allbinary\media\image\ImageUnifierCell())->jinit_ImageUnifierCell_2(\JR::arith('PLUS', \java\lang\Integer::valueOf_1(\JR::i32($cellWidth - (\JR::i32(2 * $widthReduction)))), $increaseWidth), \java\lang\Integer::valueOf_1(\JR::i32(\JR::i32($cellHeight - (\JR::i32(2 * $heightReduction))) + $increaseHeight)));
                $imageUnifierProperties->setImageUnifierCell_1($imageUnifierCell);
                $this->logUtil->putF_3('Processing Rows from Cells for each Direction', $this, $this->commonStrings->RUN);
                $index2 = 0;
                for (; ($index2 < $rows); $index2 = \JR::i32($index2 + 1)) {
                    $y = \JR::i32($cellHeight * $index2);
                    $tempBufferedImageArray = \JR::newArray($columns, null);
                    $index3 = 0;
                    for (; ($index3 < $columns); $index3 = \JR::i32($index3 + 1)) {
                        $tempBufferedImageArray[$index3] = $generatedBufferedImageArray[$index2][$index3];
                        $nameEnding = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->DIRECTION_NAME[$index2])->append_1($this->commonSeps->UNDERSCORE)->appendint_1(1)->append_1($this->_ROW)->toString_0();
                    }
                    $generatedBufferedImage = \org\allbinary\media\image\ImageUnifierUtil::getInstance_0()->getImage_2($tempBufferedImageArray, $imageUnifierProperties);
                    $visitor->visit_3($generatedBufferedImage, $nameEnding, $index);
                }
            }
        }
    }
}

\org\allbinary\media\image\SpriteSplitterUtil::jclinit();

