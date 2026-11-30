<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class MirrorSpriteImageJPanel extends \javax\swing\JPanel implements \org\allbinary\media\image\ImageProcessorInputCompositeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageStrings = null;
    public $imageProcessorInput = null;
    public $result = null;
    public $generateJButton = null;
    public $horizontalJCheckBox = null;
    public $imageHeightIsFrameSizeJCheckBox = null;
    public $jLabel2 = null;
    public $jLayeredPane1 = null;
    public $jPanel1 = null;
    public $jPanel2 = null;
    public $jPanel3 = null;
    public $verticleJCheckBox = null;
    public $writeOverOriginalJCheckBox = null;
    public static $jci_MirrorSpriteImageJPanel = false;

    public static function jclinit() {
        if (self::$jci_MirrorSpriteImageJPanel) {
            return;
        }
        self::$jci_MirrorSpriteImageJPanel = true;
    }

    public function initFields_MirrorSpriteImageJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageStrings = \org\allbinary\media\image\ImageStrings::getInstance_0();
        return $this;
    }
    public function jinit_MirrorSpriteImageJPanel_1($imageProcessorInput) {
        $this->jinit_JPanel_0();
        $this->initFields_MirrorSpriteImageJPanel();
        $this->logUtil->putF_3('Starting', $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        $this->imageProcessorInput = $imageProcessorInput;
        return $this;
    }
    public function process_0() {
        (new \org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1())->jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1_1($this)->start_0();
    }
    public function initComponents_0() {
        $this->jLayeredPane1 = (new \javax\swing\JLayeredPane())->jinit_JLayeredPane_0();
        $this->jPanel1 = (new \org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1())->jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1_1($this);
        $this->jPanel2 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->imageHeightIsFrameSizeJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->horizontalJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->verticleJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->writeOverOriginalJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->generateJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jPanel3 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $jPanel1Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel1);
        $this->jPanel1->setLayout_1($jPanel1Layout);
        $jPanel1Layout->setHorizontalGroup_1($jPanel1Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_3(0, 507, \java\lang\Short::$MAX_VALUE));
        $jPanel1Layout->setVerticalGroup_1($jPanel1Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_3(0, 230, \java\lang\Short::$MAX_VALUE));
        $this->imageHeightIsFrameSizeJCheckBox->setSelected_1(true);
        $this->imageHeightIsFrameSizeJCheckBox->setText_1('Image Height Is Frame Size');
        $this->imageHeightIsFrameSizeJCheckBox->setEnabled_1(false);
        $this->imageHeightIsFrameSizeJCheckBox->addActionListener_1((new \org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2())->jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2_1($this));
        $this->horizontalJCheckBox->setSelected_1(true);
        $this->horizontalJCheckBox->setText_1('Horizontal');
        $this->horizontalJCheckBox->setEnabled_1(false);
        $this->verticleJCheckBox->setText_1('Verticle');
        $this->verticleJCheckBox->setEnabled_1(false);
        $this->writeOverOriginalJCheckBox->setText_1('Write Over Original');
        $this->generateJButton->setText_1('Generate');
        $this->generateJButton->addActionListener_1((new \org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3())->jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3_1($this));
        $jPanel2Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel2);
        $this->jPanel2->setLayout_1($jPanel2Layout);
        $jPanel2Layout->setHorizontalGroup_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel2Layout->createSequentialGroup_0()->addContainerGap_2(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->add_1($this->verticleJCheckBox)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->UNRELATED)->add_1($this->horizontalJCheckBox)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->imageHeightIsFrameSizeJCheckBox)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->writeOverOriginalJCheckBox)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_1($this->generateJButton)));
        $jPanel2Layout->setVerticalGroup_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel2Layout->createSequentialGroup_0()->add_1($jPanel2Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->BASELINE)->add_4($this->imageHeightIsFrameSizeJCheckBox, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->add_1($this->horizontalJCheckBox)->add_1($this->verticleJCheckBox)->add_1($this->writeOverOriginalJCheckBox)->add_4($this->generateJButton, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, 25, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE))->addContainerGap_0()));
        $this->jLabel2->setText_1('Results:');
        $jPanel3Layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this->jPanel3);
        $this->jPanel3->setLayout_1($jPanel3Layout);
        $jPanel3Layout->setHorizontalGroup_1($jPanel3Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($jPanel3Layout->createSequentialGroup_0()->add_1($this->jLabel2)->addContainerGap_2(448, \java\lang\Short::$MAX_VALUE)));
        $jPanel3Layout->setVerticalGroup_1($jPanel3Layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($this->jLabel2));
        $layout = (new \org\allbinary\image\gui\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_2(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->TRAILING, $layout->createSequentialGroup_0()->addContainerGap_0()->add_4($this->jPanel3, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addContainerGap_0())->add_4($this->jPanel1, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->add_1($layout->createSequentialGroup_0()->add_4($this->jPanel2, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addContainerGap_2(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($layout->createSequentialGroup_0()->add_4($this->jPanel2, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, 25, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_4($this->jPanel3, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addPreferredGap_1(\org\allbinary\image\gui\org::$jdesktop->layout->LayoutStyle->RELATED)->add_4($this->jPanel1, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\image\gui\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
    }
    public function generateJButtonActionPerformed_1($evt) {
        $this->process_0();
    }
    public function imageHeightIsFrameSizeJCheckBoxActionPerformed_1($evt) {
    }
    public function getImageProcessorInput_0() {
        return $this->imageProcessorInput;
    }
    public function setImageProcessorInput_1($imageProcessorInput) {
        $this->imageProcessorInput = $imageProcessorInput;
    }
}

class MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1 extends \java\lang\Thread {
    public $jouter = null;
    public static $jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1 = false;

    public static function jclinit() {
        if (self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1) {
            return;
        }
        self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1 = true;
    }

    public function initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1() {
        return $this;
    }
        public function jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1_1($jouter) {
            $this->jinit_Thread_0();
            $this->initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1();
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
                    $generatedBufferedImageArray = \org\allbinary\media\image\MirrorImageUtil::getInstance_0()->getImages_3($bufferedImageArray[$index], $this->jouter->verticleJCheckBox->isSelected_0(), $this->jouter->horizontalJCheckBox->isSelected_0());
                    $this->jouter->result = \org\allbinary\media\image\BufferedImageUtil2::getInstance_0()->createSpriteImage_1($generatedBufferedImageArray);
                    $this->jouter->getParent_0()->repaint_0();
                    $file = $imageProcessorInput->getFiles_0()[$index];
                    if ((!$this->jouter->writeOverOriginalJCheckBox->isSelected_0())) {
                        $filePath = $file->getAbsolutePath_0();
                        $extensionIndex = \JS::indexOf_1($filePath, $this->jouter->imageStrings->PNG_EXTENSION);
                        $filePath = ((\JR::s(\JS::substring_2($filePath, 0, $extensionIndex)) . '_mirror') . \JR::s($this->jouter->imageStrings->PNG_EXTENSION));
                        $logUtil->putF_3(('Renamed File: ' . \JR::s($filePath)), $this, $this->jouter->commonStrings->RUN);
                        $file = (new \java\io\File())->jinit_File_1($filePath);
                    }
                    $isWritten = \javax\imageio\ImageIO::write_3($this->jouter->result, $this->jouter->imageStrings->PNG, $file);
                    $logUtil->putF_3(((('File: ' . \JR::str($file)) . ' Wrote: ') . \JR::bstr($isWritten)), $this, $this->jouter->commonStrings->RUN);
                }
            } catch (\Throwable $jxN76067) {
                $jcN76067 = \JR::caught($jxN76067);
                if (($jcN76067 instanceof \java\lang\Exception)) {
                    $e = $jcN76067;
                $logUtil->put_4($this->jouter->commonStrings->EXCEPTION, $this, $this->jouter->commonStrings->RUN, $e);
                } else {
                    throw $jxN76067;
                }
            }
        }
}

class MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1 extends \javax\swing\JPanel {
    public $jouter = null;
    public static $jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_JPanel_0();
            $this->initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function paint_1($graphics) {
            if (($this->jouter->result !== null)) {
                $graphics->drawImage_6($this->jouter->result, 0, 0, $this->jouter->result->getWidth_1(null), $this->jouter->result->getHeight_1(null), null);
            }
        }
}

class MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->imageHeightIsFrameSizeJCheckBoxActionPerformed_1($evt);
        }
}

class MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->generateJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\image\gui\MirrorSpriteImageJPanel::jclinit();
\org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_process_1::jclinit();
\org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\image\gui\MirrorSpriteImageJPanel_MirrorSpriteImageJPanel_Anon_initComponents_3::jclinit();

