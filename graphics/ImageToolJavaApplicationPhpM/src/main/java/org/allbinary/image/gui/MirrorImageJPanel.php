<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class MirrorImageJPanel extends \javax\swing\JPanel implements \org\allbinary\media\image\ImageProcessorInputCompositeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageStrings = null;
    public $imageProcessorInput = null;
    public $result = null;
    public $buttonGroup = null;
    public $generateJButton = null;
    public $horizontalJCheckBox = null;
    public $jLabel2 = null;
    public $jLayeredPane1 = null;
    public $jPanel1 = null;
    public $jPanel2 = null;
    public $jPanel3 = null;
    public $renameJRadioButton = null;
    public $verticleJCheckBox = null;
    public $writeOverOriginalJRadioButton = null;
    public static $jci_MirrorImageJPanel = false;

    public static function jclinit() {
        if (self::$jci_MirrorImageJPanel) {
            return;
        }
        self::$jci_MirrorImageJPanel = true;
    }

    public function initFields_MirrorImageJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageStrings = \org\allbinary\media\image\ImageStrings::getInstance_0();
        return $this;
    }
    public function jinit_MirrorImageJPanel_1($imageProcessorInput) {
        $this->jinit_JPanel_0();
        $this->initFields_MirrorImageJPanel();
        $this->logUtil->putF_3('Starting', $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        $this->imageProcessorInput = $imageProcessorInput;
        return $this;
    }
    public function process_0() {
        (new \org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_process_1())->jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_process_1_1($this)->start_0();
    }
    public function initComponents_0() {
        $this->jLayeredPane1 = (new \javax\swing\JLayeredPane())->jinit_JLayeredPane_0();
        $this->buttonGroup = (new \javax\swing\ButtonGroup())->jinit_ButtonGroup_0();
        $this->jPanel1 = (new \org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1())->jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1_1($this);
        $this->jPanel2 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->horizontalJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->verticleJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->generateJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->renameJRadioButton = (new \javax\swing\JRadioButton())->jinit_JRadioButton_0();
        $this->writeOverOriginalJRadioButton = (new \javax\swing\JRadioButton())->jinit_JRadioButton_0();
        $this->jPanel3 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $jPanel1Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel1);
        $this->jPanel1->setLayout_1($jPanel1Layout);
        $jPanel1Layout->setHorizontalGroup_1($jPanel1Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_3(0, 522, \java\lang\Short::$MAX_VALUE));
        $jPanel1Layout->setVerticalGroup_1($jPanel1Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_3(0, 230, \java\lang\Short::$MAX_VALUE));
        $this->horizontalJCheckBox->setSelected_1(true);
        $this->horizontalJCheckBox->setText_1('Horizontal');
        $this->horizontalJCheckBox->setEnabled_1(false);
        $this->verticleJCheckBox->setText_1('Verticle');
        $this->verticleJCheckBox->setEnabled_1(false);
        $this->generateJButton->setText_1('Generate');
        $this->generateJButton->addActionListener_1((new \org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2())->jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2_1($this));
        $this->renameJRadioButton->setText_1('Save As filename_mirror');
        $this->renameJRadioButton->addActionListener_1((new \org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3())->jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3_1($this));
        $this->writeOverOriginalJRadioButton->setText_1('Write Over Original');
        $jPanel2Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel2);
        $this->jPanel2->setLayout_1($jPanel2Layout);
        $jPanel2Layout->setHorizontalGroup_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel2Layout->createSequentialGroup_0()->addContainerGap_2(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->add_1($this->verticleJCheckBox)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->UNRELATED)->add_1($this->horizontalJCheckBox)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->writeOverOriginalJRadioButton)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->UNRELATED)->add_1($this->renameJRadioButton)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->generateJButton)->add_3(37, 37, 37)));
        $jPanel2Layout->setVerticalGroup_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel2Layout->createSequentialGroup_0()->add_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->BASELINE)->add_1($this->horizontalJCheckBox)->add_1($this->verticleJCheckBox)->add_1($this->writeOverOriginalJRadioButton)->add_1($this->renameJRadioButton)->add_1($this->generateJButton))->addContainerGap_0()));
        $this->jLabel2->setText_1('Results:');
        $jPanel3Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel3);
        $this->jPanel3->setLayout_1($jPanel3Layout);
        $jPanel3Layout->setHorizontalGroup_1($jPanel3Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel3Layout->createSequentialGroup_0()->add_1($this->jLabel2)->addContainerGap_2(433, \java\lang\Short::$MAX_VALUE)));
        $jPanel3Layout->setVerticalGroup_1($jPanel3Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($this->jLabel2));
        $layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_2(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->TRAILING, $layout->createSequentialGroup_0()->addContainerGap_0()->add_4($this->jPanel3, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addContainerGap_0())->add_4($this->jPanel1, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->add_1($layout->createSequentialGroup_0()->add_4($this->jPanel2, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addContainerGap_2(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($layout->createSequentialGroup_0()->add_4($this->jPanel2, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, 25, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_4($this->jPanel3, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_4($this->jPanel1, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
    }
    public function generateJButtonActionPerformed_1($evt) {
        $this->process_0();
    }
    public function renameJRadioButtonActionPerformed_1($evt) {
    }
    public function getImageProcessorInput_0() {
        return $this->imageProcessorInput;
    }
    public function setImageProcessorInput_1($imageProcessorInput) {
        $this->imageProcessorInput = $imageProcessorInput;
    }
}

class MirrorImageJPanel_MirrorImageJPanel_Anon_process_1 extends \java\lang\Thread {
    public $jouter = null;
    public static $jci_MirrorImageJPanel_MirrorImageJPanel_Anon_process_1 = false;

    public static function jclinit() {
        if (self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_process_1) {
            return;
        }
        self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_process_1 = true;
    }

    public function initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_process_1() {
        return $this;
    }
        public function jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_process_1_1($jouter) {
            $this->jinit_Thread_0();
            $this->initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_process_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                $imageProcessorInput = $this->jouter->getImageProcessorInput_0();
                $bufferedImageArray = $imageProcessorInput->getBufferedImageArray_0();
                $index = 0;
                for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
                    $this->jouter->result = \org\allbinary\media\image\MirrorImageUtil::getInstance_0()->getImage_3($bufferedImageArray[$index], $this->jouter->verticleJCheckBox->isSelected_0(), $this->jouter->horizontalJCheckBox->isSelected_0());
                    $file = $imageProcessorInput->getFiles_0()[$index];
                    if ($this->jouter->writeOverOriginalJRadioButton->isSelected_0()) {
                    } else if ($this->jouter->renameJRadioButton->isSelected_0()) {
                        $filePath = $file->getAbsolutePath_0();
                        $extensionIndex = \JS::indexOf_1($filePath, $this->jouter->imageStrings->PNG_EXTENSION);
                        $filePath = ((\JR::s(\JS::substring_2($filePath, 0, $extensionIndex)) . '_mirror') . \JR::s($this->jouter->imageStrings->PNG_EXTENSION));
                        $logUtil->putF_3(('Renamed File: ' . \JR::s($filePath)), $this, $this->jouter->commonStrings->RUN);
                        $file = (new \java\io\File())->jinit_File_1($filePath);
                    }
                    $isWritten = \javax\imageio\ImageIO::write_3($this->jouter->result, $this->jouter->imageStrings->PNG, $file);
                    $logUtil->putF_3(((('File: ' . \JR::str($file)) . ' Wrote: ') . \JR::bstr($isWritten)), $this, $this->jouter->commonStrings->RUN);
                    $this->jouter->getParent_0()->repaint_0();
                }
            } catch (\Throwable $jxN75869) {
                $jcN75869 = \JR::caught($jxN75869);
                if (($jcN75869 instanceof \java\lang\Exception)) {
                    $e = $jcN75869;
                $logUtil->put_4($this->jouter->commonStrings->EXCEPTION, $this, $this->jouter->commonStrings->RUN, $e);
                } else {
                    throw $jxN75869;
                }
            }
        }
}

class MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1 extends \javax\swing\JPanel {
    public $jouter = null;
    public static $jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_JPanel_0();
            $this->initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function paint_1($graphics) {
            if (($this->jouter->result !== null)) {
                $graphics->drawImage_6($this->jouter->result, 0, 0, $this->jouter->result->getWidth_1(null), $this->jouter->result->getHeight_1(null), null);
            }
        }
}

class MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->generateJButtonActionPerformed_1($evt);
        }
}

class MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->renameJRadioButtonActionPerformed_1($evt);
        }
}

\org\allbinary\image\gui\MirrorImageJPanel::jclinit();
\org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_process_1::jclinit();
\org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\image\gui\MirrorImageJPanel_MirrorImageJPanel_Anon_initComponents_3::jclinit();

