<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class CanvasImageJPanel extends \javax\swing\JPanel implements \org\allbinary\media\image\ImageProcessedVisitor {
    public $logUtil = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $imageStrings = null;
    public $imageProcessorInput = null;
    public $result = null;
    public $generateJButton = null;
    public $heightReductionTextField = null;
    public $heightReductionTextField1 = null;
    public $jLabel4 = null;
    public $jLabel5 = null;
    public $jLabel6 = null;
    public $jLabel7 = null;
    public $jLabel8 = null;
    public $jPanel1 = null;
    public $jPanel2 = null;
    public $widthReductionTextField = null;
    public $widthReductionTextField1 = null;
    public $writeOverOriginalJCheckBox = null;
    public static $jci_CanvasImageJPanel = false;

    public static function jclinit() {
        if (self::$jci_CanvasImageJPanel) {
            return;
        }
        self::$jci_CanvasImageJPanel = true;
    }

    public function initFields_CanvasImageJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->imageStrings = \org\allbinary\media\image\ImageStrings::getInstance_0();
        return $this;
    }
    public function jinit_CanvasImageJPanel_1($imageProcessorInput) {
        $this->jinit_JPanel_0();
        $this->initFields_CanvasImageJPanel();
        $this->initComponents_0();
        $this->imageProcessorInput = $imageProcessorInput;
        return $this;
    }
    public function process_0() {
        (new \org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_process_1())->jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_process_1_1($this)->start_0();
    }
    public function initComponents_0() {
        $this->writeOverOriginalJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->jPanel1 = (new \org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1())->jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1_1($this);
        $this->generateJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel4 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jPanel2 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jLabel5 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->widthReductionTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel6 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->heightReductionTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->widthReductionTextField1 = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel7 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel8 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->heightReductionTextField1 = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->writeOverOriginalJCheckBox->setSelected_1(true);
        $this->writeOverOriginalJCheckBox->setText_1('Write Over Original');
        $this->writeOverOriginalJCheckBox->addActionListener_1((new \org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2())->jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2_1($this));
        $jPanel1Layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->jPanel1);
        $this->jPanel1->setLayout_1($jPanel1Layout);
        $jPanel1Layout->setHorizontalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 0, \java\lang\Short::$MAX_VALUE));
        $jPanel1Layout->setVerticalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 196, \java\lang\Short::$MAX_VALUE));
        $this->generateJButton->setText_1('Generate');
        $this->generateJButton->addActionListener_1((new \org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3())->jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3_1($this));
        $this->jLabel4->setText_1('Results:');
        $this->jLabel5->setText_1('Right:');
        $this->widthReductionTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->widthReductionTextField->addActionListener_1((new \org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4())->jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4_1($this));
        $this->jLabel6->setText_1('Bottom');
        $this->heightReductionTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->widthReductionTextField1->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->widthReductionTextField1->addActionListener_1((new \org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5())->jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5_1($this));
        $this->jLabel7->setText_1('Top');
        $this->jLabel8->setText_1('Left:');
        $this->heightReductionTextField1->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $jPanel2Layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->jPanel2);
        $this->jPanel2->setLayout_1($jPanel2Layout);
        $jPanel2Layout->setHorizontalGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($jPanel2Layout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->jLabel8)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->widthReductionTextField1, \javax\swing\GroupLayout::$PREFERRED_SIZE, 41, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel5)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->widthReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 41, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel7)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->heightReductionTextField1, \javax\swing\GroupLayout::$PREFERRED_SIZE, 46, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel6)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->heightReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 46, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addContainerGap_2(140, \java\lang\Short::$MAX_VALUE)));
        $jPanel2Layout->setVerticalGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $jPanel2Layout->createSequentialGroup_0()->addGap_3(0, 16, \java\lang\Short::$MAX_VALUE)->addGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel6)->addComponent_4($this->heightReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel8)->addComponent_4($this->widthReductionTextField1, \javax\swing\GroupLayout::$PREFERRED_SIZE, 22, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel7)->addComponent_4($this->heightReductionTextField1, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel5)->addComponent_4($this->widthReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 22, \javax\swing\GroupLayout::$PREFERRED_SIZE)))));
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_4($this->jPanel2, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addGap_3(78, 78, 78))->addGroup_1($layout->createSequentialGroup_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addContainerGap_0()->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE))->addGroup_1($layout->createSequentialGroup_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->jLabel4)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->writeOverOriginalJCheckBox)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->generateJButton)))->addGap_3(0, 0, \java\lang\Short::$MAX_VALUE)))->addContainerGap_0()));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_4($this->jPanel2, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->generateJButton)->addComponent_1($this->writeOverOriginalJCheckBox))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel4)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
    }
    public function writeOverOriginalJCheckBoxActionPerformed_1($evt) {
    }
    public function generateJButtonActionPerformed_1($evt) {
        $this->process_0();
    }
    public function widthReductionTextFieldActionPerformed_1($evt) {
    }
    public function widthReductionTextField1ActionPerformed_1($evt) {
    }
    public function getImageProcessorInput_0() {
        return $this->imageProcessorInput;
    }
    public function setImageProcessorInput_1($imageProcessorInput) {
        $this->imageProcessorInput = $imageProcessorInput;
    }
    public function visit_3($generatedBufferedImage, $name, $index) {
        $this->logUtil->putF_3($this->commonStrings->VISIT, $this, $this->commonStrings->VISIT);
        $this->result = $generatedBufferedImage;
        $this->getParent_0()->repaint_0();
        $file = $this->imageProcessorInput->getFiles_0()[$index];
        if ((!$this->writeOverOriginalJCheckBox->isSelected_0())) {
            $filePath = $file->getAbsolutePath_0();
            $extensionIndex = \JS::indexOf_1($filePath, $this->imageStrings->PNG_EXTENSION);
            $filePath = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\JS::substring_2($filePath, 0, $extensionIndex))->append_1($this->commonSeps->UNDERSCORE)->append_1($name)->append_1($this->imageStrings->PNG_EXTENSION)->toString_0();
            $file = (new \java\io\File())->jinit_File_1($filePath);
        }
        $isWritten = \javax\imageio\ImageIO::write_3($this->result, $this->imageStrings->PNG, $file);
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('File: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($file))->append_1(' Wrote: ')->appendboolean_1($isWritten)->toString_0(), $this, $this->commonStrings->RUN);
    }
}

class CanvasImageJPanel_CanvasImageJPanel_Anon_process_1 extends \java\lang\Thread {
    public $jouter = null;
    public static $jci_CanvasImageJPanel_CanvasImageJPanel_Anon_process_1 = false;

    public static function jclinit() {
        if (self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_process_1) {
            return;
        }
        self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_process_1 = true;
    }

    public function initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_process_1() {
        return $this;
    }
        public function jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_process_1_1($jouter) {
            $this->jinit_Thread_0();
            $this->initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_process_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                $canvasTrimUtil = \org\allbinary\media\image\CanvasTrimUtil::getInstance_0();
                $canvasExpandUtil = \org\allbinary\media\image\CanvasExpandUtil::getInstance_0();
                $leftReduction = \java\lang\Integer::valueOf_1($this->jouter->widthReductionTextField1->getText_0());
                $topReduction = \java\lang\Integer::valueOf_1($this->jouter->heightReductionTextField1->getText_0());
                $widthReduction = \java\lang\Integer::valueOf_1($this->jouter->widthReductionTextField->getText_0());
                $heightReduction = \java\lang\Integer::valueOf_1($this->jouter->heightReductionTextField->getText_0());
                if ((((($leftReduction <= 0) || ($topReduction <= 0)) || ($widthReduction <= 0)) || ($heightReduction <= 0))) {
                    $canvasTrimUtil->process_6($this->jouter->getImageProcessorInput_0(), \JR::i32(-$leftReduction), \JR::i32(-$topReduction), \JR::i32(-$widthReduction), \JR::i32(-$heightReduction), $this->jouter);
                } else {
                    $canvasExpandUtil->process_4($this->jouter->getImageProcessorInput_0(), $leftReduction, $topReduction, $this->jouter);
                }
            } catch (\Throwable $jxN77434) {
                $jcN77434 = \JR::caught($jxN77434);
                if (($jcN77434 instanceof \java\lang\Exception)) {
                    $e = $jcN77434;
                $logUtil->put_4($this->jouter->commonStrings->EXCEPTION, $this, $this->jouter->commonStrings->RUN, $e);
                } else {
                    throw $jxN77434;
                }
            }
        }
}

class CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1 extends \javax\swing\JPanel {
    public $jouter = null;
    public static $jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_JPanel_0();
            $this->initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function paint_1($graphics) {
            if (($this->jouter->result !== null)) {
                $graphics->drawImage_6($this->jouter->result, 0, 0, $this->jouter->result->getWidth_1(null), $this->jouter->result->getHeight_1(null), null);
            }
        }
}

class CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->writeOverOriginalJCheckBoxActionPerformed_1($evt);
        }
}

class CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->generateJButtonActionPerformed_1($evt);
        }
}

class CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->widthReductionTextFieldActionPerformed_1($evt);
        }
}

class CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5) {
            return;
        }
        self::$jci_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5 = true;
    }

    public function initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->widthReductionTextField1ActionPerformed_1($evt);
        }
}

\org\allbinary\image\gui\CanvasImageJPanel::jclinit();
\org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_process_1::jclinit();
\org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_4::jclinit();
\org\allbinary\image\gui\CanvasImageJPanel_CanvasImageJPanel_Anon_initComponents_5::jclinit();

