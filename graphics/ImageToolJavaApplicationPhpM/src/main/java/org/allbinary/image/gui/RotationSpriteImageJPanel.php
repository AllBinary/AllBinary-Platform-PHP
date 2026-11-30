<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class RotationSpriteImageJPanel extends \javax\swing\JPanel implements \org\allbinary\media\image\ImageProcessorInputCompositeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageStrings = null;
    public $imageProcessorInput = null;
    public $result = null;
    public $generateJButton = null;
    public $jLabel1 = null;
    public $jLabel2 = null;
    public $jLabel3 = null;
    public $jPanel1 = null;
    public $jPanel2 = null;
    public $jPanel3 = null;
    public $totalAngleJComboBox = null;
    public $totalFramesJComboBox = null;
    public $writeOverOriginalJCheckBox = null;
    public static $jci_RotationSpriteImageJPanel = false;

    public static function jclinit() {
        if (self::$jci_RotationSpriteImageJPanel) {
            return;
        }
        self::$jci_RotationSpriteImageJPanel = true;
    }

    public function initFields_RotationSpriteImageJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageStrings = \org\allbinary\media\image\ImageStrings::getInstance_0();
        return $this;
    }
    public function jinit_RotationSpriteImageJPanel_1($imageProcessorInput) {
        $this->jinit_JPanel_0();
        $this->initFields_RotationSpriteImageJPanel();
        $this->initComponents_0();
        $this->imageProcessorInput = $imageProcessorInput;
        return $this;
    }
    public function process_0() {
        (new \org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1())->jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1_1($this)->start_0();
    }
    public function initComponents_0() {
        $this->jPanel1 = (new \org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1())->jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1_1($this);
        $this->jPanel2 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->totalFramesJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->generateJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->totalAngleJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->jLabel3 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->writeOverOriginalJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->jPanel3 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $jPanel1Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel1);
        $this->jPanel1->setLayout_1($jPanel1Layout);
        $jPanel1Layout->setHorizontalGroup_1($jPanel1Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_3(0, 436, \java\lang\Short::$MAX_VALUE));
        $jPanel1Layout->setVerticalGroup_1($jPanel1Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_3(0, 227, \java\lang\Short::$MAX_VALUE));
        $this->totalFramesJComboBox->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1(\JR::arr([\org\allbinary\string\CommonPhoneStrings::getInstance_0()->FOUR, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->NINE, '18', '20', '36'])));
        $this->jLabel1->setText_1('Total Frames:');
        $this->generateJButton->setText_1('Generate');
        $this->generateJButton->addActionListener_1((new \org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2())->jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2_1($this));
        $this->totalAngleJComboBox->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1(\JR::arr(['360', '90'])));
        $this->totalAngleJComboBox->addActionListener_1((new \org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3())->jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3_1($this));
        $this->jLabel3->setText_1('Total Angle:');
        $this->writeOverOriginalJCheckBox->setText_1('Write Over Original');
        $jPanel2Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel2);
        $this->jPanel2->setLayout_1($jPanel2Layout);
        $jPanel2Layout->setHorizontalGroup_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel2Layout->createSequentialGroup_0()->add_3(8, 8, 8)->add_1($this->jLabel1)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_4($this->totalFramesJComboBox, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->jLabel3)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_4($this->totalAngleJComboBox, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->writeOverOriginalJCheckBox)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->generateJButton)->addContainerGap_2(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $jPanel2Layout->setVerticalGroup_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->BASELINE)->add_1($this->jLabel1)->add_4($this->totalFramesJComboBox, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->add_1($this->generateJButton)->add_4($this->totalAngleJComboBox, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->add_1($this->jLabel3)->add_1($this->writeOverOriginalJCheckBox)));
        $this->jLabel2->setText_1('Results:');
        $jPanel3Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel3);
        $this->jPanel3->setLayout_1($jPanel3Layout);
        $jPanel3Layout->setHorizontalGroup_1($jPanel3Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel3Layout->createSequentialGroup_0()->add_1($this->jLabel2)->addContainerGap_2(377, \java\lang\Short::$MAX_VALUE)));
        $jPanel3Layout->setVerticalGroup_1($jPanel3Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($this->jLabel2));
        $layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_5(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->TRAILING, $this->jPanel2, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->add_1($layout->createSequentialGroup_0()->addContainerGap_0()->add_4($this->jPanel3, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addContainerGap_0())->add_4($this->jPanel1, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($layout->createSequentialGroup_0()->add_4($this->jPanel2, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->UNRELATED)->add_4($this->jPanel3, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_4($this->jPanel1, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
    }
    public function generateJButtonActionPerformed_1($evt) {
        $this->process_0();
    }
    public function totalAngleJComboBoxActionPerformed_1($evt) {
    }
    public function getImageProcessorInput_0() {
        return $this->imageProcessorInput;
    }
    public function setImageProcessorInput_1($imageProcessorInput) {
        $this->imageProcessorInput = $imageProcessorInput;
    }
}

class RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1 extends \java\lang\Thread {
    public $jouter = null;
    public static $jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1 = false;

    public static function jclinit() {
        if (self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1) {
            return;
        }
        self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1 = true;
    }

    public function initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1() {
        return $this;
    }
        public function jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1_1($jouter) {
            $this->jinit_Thread_0();
            $this->initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                $generatedBufferedImageArray = null;
                $imageProcessorInput = $this->jouter->getImageProcessorInput_0();
                $bufferedImageArray = $imageProcessorInput->getBufferedImageArray_0();
                $index = 0;
                for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
                    $totalFrames = \java\lang\Integer::valueOf_1($this->jouter->totalFramesJComboBox->getSelectedItem_0());
                    $totalAngle = \java\lang\Integer::valueOf_1($this->jouter->totalAngleJComboBox->getSelectedItem_0());
                    $generatedBufferedImageArray = \org\allbinary\media\image\ImageJ2SERotationUtil::getInstance_0()->getRotatedImages_3($bufferedImageArray[$index], $totalFrames, $totalAngle);
                    $this->jouter->result = \org\allbinary\media\image\ImageJ2SERotationUtil::getInstance_0()->createSpriteImage_1($generatedBufferedImageArray);
                    $this->jouter->getParent_0()->repaint_0();
                    $file = $imageProcessorInput->getFiles_0()[$index];
                    if ((!$this->jouter->writeOverOriginalJCheckBox->isSelected_0())) {
                        $filePath = $file->getAbsolutePath_0();
                        $extensionIndex = \JS::indexOf_1($filePath, $this->jouter->imageStrings->PNG_EXTENSION);
                        $filePath = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\JS::substring_2($filePath, 0, $extensionIndex))->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->UNDERSCORE)->append_1('sprite')->append_1($this->jouter->imageStrings->PNG_EXTENSION)->toString_0();
                        $logUtil->putF_3(('New File Path: ' . \JR::s($filePath)), $this, $this->jouter->commonStrings->RUN);
                        $file = (new \java\io\File())->jinit_File_1($filePath);
                    }
                    $isWritten = \javax\imageio\ImageIO::write_3($this->jouter->result, $this->jouter->imageStrings->PNG, $file);
                    $logUtil->putF_3(((('File: ' . \JR::str($file)) . ' Wrote: ') . \JR::bstr($isWritten)), $this, $this->jouter->commonStrings->RUN);
                }
            } catch (\Throwable $jxN76536) {
                $jcN76536 = \JR::caught($jxN76536);
                if (($jcN76536 instanceof \java\lang\Exception)) {
                    $e = $jcN76536;
                $logUtil->put_4($this->jouter->commonStrings->EXCEPTION, $this, $this->jouter->commonStrings->RUN, $e);
                } else {
                    throw $jxN76536;
                }
            }
        }
}

class RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1 extends \javax\swing\JPanel {
    public $jouter = null;
    public static $jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_JPanel_0();
            $this->initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function paint_1($graphics) {
            if (($this->jouter->result !== null)) {
                $graphics->drawImage_6($this->jouter->result, 0, 0, $this->jouter->result->getWidth_1(null), $this->jouter->result->getHeight_1(null), null);
            }
        }
}

class RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->generateJButtonActionPerformed_1($evt);
        }
}

class RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->totalAngleJComboBoxActionPerformed_1($evt);
        }
}

\org\allbinary\image\gui\RotationSpriteImageJPanel::jclinit();
\org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_process_1::jclinit();
\org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\image\gui\RotationSpriteImageJPanel_RotationSpriteImageJPanel_Anon_initComponents_3::jclinit();

