<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class ImageJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $canvasStrings = null;
    public $isDrawn = false;
    public $bufferedImage = null;
    public static $jci_ImageJPanel = false;

    public static function jclinit() {
        if (self::$jci_ImageJPanel) {
            return;
        }
        self::$jci_ImageJPanel = true;
    }

    public function initFields_ImageJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
        $this->isDrawn = false;
        return $this;
    }
    public function jinit_ImageJPanel_1($bufferedImage) {
        $this->jinit_JPanel_0();
        $this->initFields_ImageJPanel();
        $this->initComponents_0();
        $this->bufferedImage = $bufferedImage;
        $this->setSize_2($this->bufferedImage->getWidth_1(null), $this->bufferedImage->getHeight_1(null));
        return $this;
    }
    public function paint_1($graphics) {
        if ((!$this->isDrawn)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->canvasStrings->PAINT);
            $graphics->drawImage_6($this->bufferedImage, 0, 0, $this->bufferedImage->getWidth_1(null), $this->bufferedImage->getHeight_1(null), null);
            $this->isDrawn = true;
        }
    }
    public function initComponents_0() {
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 400, \java\lang\Short::$MAX_VALUE));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 300, \java\lang\Short::$MAX_VALUE));
    }
}

\org\allbinary\image\gui\ImageJPanel::jclinit();

