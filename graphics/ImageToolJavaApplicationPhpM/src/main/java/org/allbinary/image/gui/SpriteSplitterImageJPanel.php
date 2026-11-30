<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class SpriteSplitterImageJPanel extends \javax\swing\JPanel implements \org\allbinary\media\image\ImageProcessedVisitor {
    public $logUtil = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $imageStrings = null;
    public $imageProcessorInput = null;
    public $result = null;
    public $generateJButton = null;
    public $heightReductionTextField = null;
    public $increaseHeightTextField = null;
    public $increaseWidthTextField = null;
    public $jLabel1 = null;
    public $jLabel2 = null;
    public $jLabel3 = null;
    public $jLabel4 = null;
    public $jLabel5 = null;
    public $jLabel6 = null;
    public $jLabel7 = null;
    public $jLabel8 = null;
    public $jPanel1 = null;
    public $jPanel2 = null;
    public $spriteTypeJComboBox = null;
    public $totalAnimationsJComboBox = null;
    public $totalFramesJComboBox = null;
    public $widthReductionTextField = null;
    public $writeOverOriginalJCheckBox = null;
    public static $jci_SpriteSplitterImageJPanel = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel = true;
    }

    public function initFields_SpriteSplitterImageJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->imageStrings = \org\allbinary\media\image\ImageStrings::getInstance_0();
        return $this;
    }
    public function jinit_SpriteSplitterImageJPanel_1($imageProcessorInput) {
        $this->jinit_JPanel_0();
        $this->initFields_SpriteSplitterImageJPanel();
        $this->initComponents_0();
        $this->imageProcessorInput = $imageProcessorInput;
        return $this;
    }
    public function process_0() {
        (new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1_1($this)->start_0();
    }
    public function initComponents_0() {
        $this->writeOverOriginalJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->widthReductionTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel5 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jPanel1 = (new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1_1($this);
        $this->jLabel4 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel6 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->heightReductionTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->generateJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jPanel2 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->totalFramesJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $size = 70;
        $animationStringArray2 = \JR::newArray(\JR::i32($size - 1), null);
        $index = 1;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $animationStringArray2[\JR::i32($index - 1)] = \java\lang\Integer::toString_1($index);
        }
        $this->totalFramesJComboBox->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1($animationStringArray2));
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->totalAnimationsJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $animationStringArray = \JR::newArray(\JR::i32($size - 1), null);
        $index = 1;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $animationStringArray[\JR::i32($index - 1)] = \java\lang\Integer::toString_1($index);
        }
        $this->totalAnimationsJComboBox->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1($animationStringArray));
        $this->jLabel3 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->spriteTypeJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->spriteTypeJComboBox->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1(\JR::arr([\org\allbinary\media\image\SpriteSplitterUtil::getInstance_0()->DIRECTIONAL_ANIMATIONS, \org\allbinary\media\image\SpriteSplitterUtil::getInstance_0()->HORIZONTAL_ANIMATIONS, \org\allbinary\media\image\SpriteSplitterUtil::getInstance_0()->HORIZONTAL_SPRITE])));
        $this->jLabel7 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->increaseWidthTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel8 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->increaseHeightTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->writeOverOriginalJCheckBox->setText_1('Write Over Original');
        $this->writeOverOriginalJCheckBox->addActionListener_1((new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2_1($this));
        $this->widthReductionTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->widthReductionTextField->addActionListener_1((new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3_1($this));
        $this->jLabel5->setText_1('Less Width:');
        $this->jLabel4->setText_1('Results:');
        $jPanel1Layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->jPanel1);
        $this->jPanel1->setLayout_1($jPanel1Layout);
        $jPanel1Layout->setHorizontalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($jPanel1Layout->createSequentialGroup_0()->addComponent_1($this->jLabel4)->addGap_3(0, 0, \java\lang\Short::$MAX_VALUE)));
        $jPanel1Layout->setVerticalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($jPanel1Layout->createSequentialGroup_0()->addComponent_1($this->jLabel4)->addGap_3(0, 184, \java\lang\Short::$MAX_VALUE)));
        $this->jLabel6->setText_1('Less Height:');
        $this->heightReductionTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->generateJButton->setText_1('Generate');
        $this->generateJButton->addActionListener_1((new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4_1($this));
        $this->jLabel1->setText_1('Row Total:');
        $this->totalFramesJComboBox->setSelectedIndex_1(1);
        $this->totalFramesJComboBox->addActionListener_1((new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5_1($this));
        $this->jLabel2->setText_1('Column Total :');
        $this->totalAnimationsJComboBox->setSelectedIndex_1(3);
        $this->totalAnimationsJComboBox->addActionListener_1((new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6_1($this));
        $this->jLabel3->setText_1('Type:');
        $this->spriteTypeJComboBox->addActionListener_1((new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7_1($this));
        $jPanel2Layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->jPanel2);
        $this->jPanel2->setLayout_1($jPanel2Layout);
        $jPanel2Layout->setHorizontalGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $jPanel2Layout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->jLabel1)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->totalFramesJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, 48, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel2)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->totalAnimationsJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, 39, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel3)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->spriteTypeJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, 172, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addContainerGap_2(\javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $jPanel2Layout->setVerticalGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($jPanel2Layout->createSequentialGroup_0()->addContainerGap_2(\javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addGroup_1($jPanel2Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_4($this->totalFramesJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel2)->addComponent_4($this->totalAnimationsJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel3)->addComponent_4($this->spriteTypeJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))));
        $this->jLabel7->setText_1('More Width:');
        $this->increaseWidthTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->increaseWidthTextField->addActionListener_1((new \org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8())->jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8_1($this));
        $this->jLabel8->setText_1('More Height:');
        $this->increaseHeightTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_4($this->jPanel2, \javax\swing\GroupLayout::$PREFERRED_SIZE, 415, \java\lang\Short::$MAX_VALUE)->addGap_3(78, 78, 78))->addGroup_1($layout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addGroup_1($layout->createSequentialGroup_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->writeOverOriginalJCheckBox)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->generateJButton))->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->jLabel5)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->widthReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 41, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel6)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->heightReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 46, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel7)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->increaseWidthTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 41, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel8)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->increaseHeightTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 46, \javax\swing\GroupLayout::$PREFERRED_SIZE)))->addGap_3(0, 0, \java\lang\Short::$MAX_VALUE)))->addContainerGap_0()));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_4($this->jPanel2, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel7)->addComponent_4($this->increaseWidthTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 22, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel8)->addComponent_4($this->increaseHeightTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel5)->addComponent_4($this->widthReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 22, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel6)->addComponent_4($this->heightReductionTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->writeOverOriginalJCheckBox)->addComponent_1($this->generateJButton))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
    }
    public function writeOverOriginalJCheckBoxActionPerformed_1($evt) {
    }
    public function generateJButtonActionPerformed_1($evt) {
        $this->process_0();
    }
    public function spriteTypeJComboBoxActionPerformed_1($evt) {
        $spriteSplitterUtil = \org\allbinary\media\image\SpriteSplitterUtil::getInstance_0();
        $this->jLabel1->setText_1($spriteSplitterUtil->ANIMATIONS_LABELS[$this->spriteTypeJComboBox->getSelectedIndex_0()]);
        $this->jLabel2->setText_1($spriteSplitterUtil->ANIMATIONS_LABELS[\JR::i32($this->spriteTypeJComboBox->getSelectedIndex_0() + 1)]);
    }
    public function totalAnimationsJComboBoxActionPerformed_1($evt) {
    }
    public function totalFramesJComboBoxActionPerformed_1($evt) {
    }
    public function widthReductionTextFieldActionPerformed_1($evt) {
    }
    public function increaseWidthTextFieldActionPerformed_1($evt) {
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

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1 extends \java\lang\Thread {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1_1($jouter) {
            $this->jinit_Thread_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                $spriteSplitterUtil = \org\allbinary\media\image\SpriteSplitterUtil::getInstance_0();
                $spriteType = $this->jouter->spriteTypeJComboBox->getSelectedItem_0();
                $totalFrames = \java\lang\Integer::valueOf_1($this->jouter->totalFramesJComboBox->getSelectedItem_0());
                $totalAnimations = \java\lang\Integer::valueOf_1($this->jouter->totalAnimationsJComboBox->getSelectedItem_0());
                $widthReduction = \java\lang\Integer::valueOf_1($this->jouter->widthReductionTextField->getText_0());
                $heightReduction = \java\lang\Integer::valueOf_1($this->jouter->heightReductionTextField->getText_0());
                $increaseWidth = \java\lang\Integer::valueOf_1($this->jouter->increaseWidthTextField->getText_0());
                $increaseHeight = \java\lang\Integer::valueOf_1($this->jouter->increaseHeightTextField->getText_0());
                $spriteSplitterUtil->process_9($this->jouter->getImageProcessorInput_0(), $totalFrames, $totalAnimations, $widthReduction, $heightReduction, $increaseWidth, $increaseHeight, $spriteType, $this->jouter);
            } catch (\Throwable $jxN79903) {
                $jcN79903 = \JR::caught($jxN79903);
                if (($jcN79903 instanceof \java\lang\Exception)) {
                    $e = $jcN79903;
                $logUtil->put_4($this->jouter->commonStrings->EXCEPTION, $this, $this->jouter->commonStrings->RUN, $e);
                } else {
                    throw $jxN79903;
                }
            }
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1 extends \javax\swing\JPanel {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_JPanel_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function paint_1($graphics) {
            if (($this->jouter->result !== null)) {
                $graphics->drawImage_6($this->jouter->result, 0, 0, $this->jouter->result->getWidth_1(null), $this->jouter->result->getHeight_1(null), null);
            }
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->writeOverOriginalJCheckBoxActionPerformed_1($evt);
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->widthReductionTextFieldActionPerformed_1($evt);
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->generateJButtonActionPerformed_1($evt);
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->totalFramesJComboBoxActionPerformed_1($evt);
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->totalAnimationsJComboBoxActionPerformed_1($evt);
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->spriteTypeJComboBoxActionPerformed_1($evt);
        }
}

class SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8 = false;

    public static function jclinit() {
        if (self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8) {
            return;
        }
        self::$jci_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8 = true;
    }

    public function initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8() {
        return $this;
    }
        public function jinit_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->increaseWidthTextFieldActionPerformed_1($evt);
        }
}

\org\allbinary\image\gui\SpriteSplitterImageJPanel::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_process_1::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_4::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_5::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_6::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_7::jclinit();
\org\allbinary\image\gui\SpriteSplitterImageJPanel_SpriteSplitterImageJPanel_Anon_initComponents_8::jclinit();

