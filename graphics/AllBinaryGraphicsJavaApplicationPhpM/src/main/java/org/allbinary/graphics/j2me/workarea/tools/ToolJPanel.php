<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class ToolJPanel extends \javax\swing\JPanel {
    public $arcJButton = null;
    public $charJButton = null;
    public $colorJList = null;
    public $colorJPanel = null;
    public $dottedArcJButton = null;
    public $dottedFillArcJButton = null;
    public $dottedFillRectJButton = null;
    public $dottedFillRountRectJButton = null;
    public $dottedLineJButton = null;
    public $dottedRectButton = null;
    public $fillArcJButton = null;
    public $fillRectJButton = null;
    public $fillRoundRectJButton = null;
    public $imageJButton = null;
    public $lineJButton = null;
    public $rectJButton = null;
    public $roundRectJButton = null;
    public $stringJButton = null;
    public static $jci_ToolJPanel = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel) {
            return;
        }
        self::$jci_ToolJPanel = true;
    }

    public function initFields_ToolJPanel() {
        return $this;
    }
    public function jinit_ToolJPanel_0() {
        $this->jinit_JPanel_0();
        $this->initFields_ToolJPanel();
        $this->initComponents_0();
        return $this;
    }
    public function initComponents_0() {
        $this->lineJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->rectJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->arcJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->stringJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->charJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->roundRectJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->imageJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->fillArcJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->fillRectJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->fillRoundRectJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->dottedLineJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->dottedRectButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->dottedArcJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->dottedFillRectJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->dottedFillArcJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->dottedFillRountRectJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->colorJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->colorJList = (new \javax\swing\JList())->jinit_JList_0();
        $this->setLayout_1((new \java\awt\GridLayout())->jinit_GridLayout_2(17, 1));
        $this->lineJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->lineJButton->setText_1(\org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItem::getStaticName_0());
        $this->lineJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_1())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_1_1($this));
        $this->add_1($this->lineJButton);
        $this->rectJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->rectJButton->setText_1('Rect');
        $this->rectJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_2())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_2_1($this));
        $this->add_1($this->rectJButton);
        $this->arcJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->arcJButton->setText_1('Arc');
        $this->arcJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_3())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_3_1($this));
        $this->add_1($this->arcJButton);
        $this->stringJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->stringJButton->setText_1('String');
        $this->stringJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_4())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_4_1($this));
        $this->add_1($this->stringJButton);
        $this->charJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->charJButton->setText_1('Char');
        $this->charJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_5())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_5_1($this));
        $this->add_1($this->charJButton);
        $this->roundRectJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->roundRectJButton->setText_1('Round Rect');
        $this->roundRectJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_6())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_6_1($this));
        $this->add_1($this->roundRectJButton);
        $this->imageJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->imageJButton->setText_1('Image');
        $this->imageJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_7())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_7_1($this));
        $this->add_1($this->imageJButton);
        $this->fillArcJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->fillArcJButton->setText_1('Fill Arc');
        $this->fillArcJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_8())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_8_1($this));
        $this->add_1($this->fillArcJButton);
        $this->fillRectJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->fillRectJButton->setText_1('Fill Rect');
        $this->fillRectJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_9())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_9_1($this));
        $this->add_1($this->fillRectJButton);
        $this->fillRoundRectJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->fillRoundRectJButton->setText_1('Fill Rnd Rect');
        $this->fillRoundRectJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_10())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_10_1($this));
        $this->add_1($this->fillRoundRectJButton);
        $this->dottedLineJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->dottedLineJButton->setText_1('Dot Line');
        $this->dottedLineJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_11())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_11_1($this));
        $this->add_1($this->dottedLineJButton);
        $this->dottedRectButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->dottedRectButton->setText_1('Dot Rect');
        $this->dottedRectButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_12())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_12_1($this));
        $this->add_1($this->dottedRectButton);
        $this->dottedArcJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->dottedArcJButton->setText_1('Dot Arc');
        $this->dottedArcJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_13())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_13_1($this));
        $this->add_1($this->dottedArcJButton);
        $this->dottedFillRectJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->dottedFillRectJButton->setText_1('Dot Fill Rect');
        $this->dottedFillRectJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_14())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_14_1($this));
        $this->add_1($this->dottedFillRectJButton);
        $this->dottedFillArcJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->dottedFillArcJButton->setText_1('Dot Fill Arc');
        $this->dottedFillArcJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_15())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_15_1($this));
        $this->add_1($this->dottedFillArcJButton);
        $this->dottedFillRountRectJButton->setFont_1((new \java\awt\Font())->jinit_Font_3('Dialog', 0, 10));
        $this->dottedFillRountRectJButton->setText_1('Dot Fill Rnd Rect');
        $this->dottedFillRountRectJButton->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_16())->jinit_ToolJPanel_ToolJPanel_Anon_initComponents_16_1($this));
        $this->add_1($this->dottedFillRountRectJButton);
        $this->colorJPanel->setLayout_1((new \java\awt\GridLayout())->jinit_GridLayout_2(1, 1));
        $this->colorJPanel->add_1($this->colorJList);
        $this->add_1($this->colorJPanel);
    }
    public function dottedFillRountRectJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->dottedFillRountRectJButton->getText_0());
    }
    public function dottedFillArcJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->dottedFillArcJButton->getText_0());
    }
    public function dottedFillRectJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->dottedFillRectJButton->getText_0());
    }
    public function dottedArcJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->dottedArcJButton->getText_0());
    }
    public function dottedRectButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->dottedRectButton->getText_0());
    }
    public function dottedLineJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->dottedLineJButton->getText_0());
    }
    public function fillRoundRectJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->fillRoundRectJButton->getText_0());
    }
    public function fillRectJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->fillRectJButton->getText_0());
    }
    public function fillArcJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->fillArcJButton->getText_0());
    }
    public function imageJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->imageJButton->getText_0());
    }
    public function roundRectJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->roundRectJButton->getText_0());
    }
    public function charJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->charJButton->getText_0());
    }
    public function stringJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->stringJButton->getText_0());
    }
    public function arcJButtonMousePressed_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->arcJButton->getText_0());
    }
    public function rectJButtonMouseClicked_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->rectJButton->getText_0());
    }
    public function lineJButtonMouseClicked_1($evt) {
        \org\allbinary\graphics\j2me\workarea\tools\ToolFactory::getInstance_0()->setSelectedTool_1($this->lineJButton->getText_0());
    }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_1 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function mouseClicked_1($evt) {
            $this->jouter->lineJButtonMouseClicked_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_2 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function mouseClicked_1($evt) {
            $this->jouter->rectJButtonMouseClicked_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_3 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->arcJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_4 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->stringJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_5 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_5) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_5 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_5_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->charJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_6 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_6 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_6) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_6 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_6() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_6_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_6();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->roundRectJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_7 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_7 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_7) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_7 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_7() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_7_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_7();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->imageJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_8 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_8 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_8) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_8 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_8() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_8_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_8();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->fillArcJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_9 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_9 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_9) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_9 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_9() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_9_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_9();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->fillRectJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_10 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_10 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_10) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_10 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_10() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_10_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_10();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->fillRoundRectJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_11 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_11 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_11) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_11 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_11() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_11_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_11();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->dottedLineJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_12 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_12 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_12) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_12 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_12() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_12_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_12();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->dottedRectButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_13 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_13 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_13) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_13 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_13() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_13_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_13();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->dottedArcJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_14 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_14 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_14) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_14 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_14() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_14_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_14();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->dottedFillRectJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_15 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_15 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_15) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_15 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_15() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_15_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_15();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->dottedFillArcJButtonMousePressed_1($evt);
        }
}

class ToolJPanel_ToolJPanel_Anon_initComponents_16 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_ToolJPanel_ToolJPanel_Anon_initComponents_16 = false;

    public static function jclinit() {
        if (self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_16) {
            return;
        }
        self::$jci_ToolJPanel_ToolJPanel_Anon_initComponents_16 = true;
    }

    public function initFields_ToolJPanel_ToolJPanel_Anon_initComponents_16() {
        return $this;
    }
        public function jinit_ToolJPanel_ToolJPanel_Anon_initComponents_16_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_ToolJPanel_ToolJPanel_Anon_initComponents_16();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->dottedFillRountRectJButtonMousePressed_1($evt);
        }
}

\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_4::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_5::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_6::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_7::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_8::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_9::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_10::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_11::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_12::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_13::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_14::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_15::jclinit();
\org\allbinary\graphics\j2me\workarea\tools\ToolJPanel_ToolJPanel_Anon_initComponents_16::jclinit();

