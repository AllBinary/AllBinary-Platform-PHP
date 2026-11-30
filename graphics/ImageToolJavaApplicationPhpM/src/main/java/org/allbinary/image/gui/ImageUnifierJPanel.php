<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class ImageUnifierJPanel extends \javax\swing\JPanel implements \org\allbinary\media\image\ImageProcessorInputCompositeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageStrings = null;
    public $imagesRatioUtil = null;
    public $imageProcessorInput = null;
    public $icon = null;
    public $imageUnifierProperties = null;
    public $result = null;
    public $isImageFillIn = false;
    public $avgRatioJTextField = null;
    public $cellHeightJTextField = null;
    public $cellRatioJTextField = null;
    public $cellWidthJTextField = null;
    public $columnsJTextField = null;
    public $downJButton = null;
    public $fudgeItJButton = null;
    public $imageJList = null;
    public $jButton1 = null;
    public $jButton2 = null;
    public $jButtonOrder = null;
    public $jLabel1 = null;
    public $jLabel2 = null;
    public $jLabel3 = null;
    public $jLabel4 = null;
    public $jLabel5 = null;
    public $jLabel6 = null;
    public $jPanel1 = null;
    public $jScrollPane1 = null;
    public $jScrollPane2 = null;
    public $rowsJTextField = null;
    public $upJButton = null;
    public static $jci_ImageUnifierJPanel = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel) {
            return;
        }
        self::$jci_ImageUnifierJPanel = true;
    }

    public function initFields_ImageUnifierJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageStrings = \org\allbinary\media\image\ImageStrings::getInstance_0();
        $this->imagesRatioUtil = \org\allbinary\media\image\ImagesRatioUtil::getInstance_0();
        $this->isImageFillIn = true;
        return $this;
    }
    public function jinit_ImageUnifierJPanel_1($imageProcessorInput) {
        $this->jinit_JPanel_0();
        $this->initFields_ImageUnifierJPanel();
        $this->initComponents_0();
        $this->setImageProcessorInput_1($imageProcessorInput);
        return $this;
    }
    public function init_0() {
        try {
            $imageProcessorInput = $this->getImageProcessorInput_0();
            $bufferedImageArray = $imageProcessorInput->getBufferedImageArray_0();
            $this->icon = \JR::newArray(\count($bufferedImageArray), null);
            $defaultListModel = (new \org\allbinary\image\gui\DefaultListModel())->jinit_DefaultListModel_0();
            $index = 0;
            for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
                $width = $bufferedImageArray[$index]->getWidth_0();
                $height = $bufferedImageArray[$index]->getHeight_0();
                $newWidth = 52;
                $oldRatio = \JR::ddiv($width, $height);
                $newHeight = \JR::d2i((\JR::ddiv(((float) ($newWidth)), $oldRatio)));
                $iconBufferedImage = \org\allbinary\media\image\ImageUtil::getInstance_0()->createBufferedImage_4($bufferedImageArray[$index], $newWidth, $newHeight, true);
                $this->icon[$index] = (new \org\allbinary\image\gui\ImageIconUnique())->jinit_ImageIconUnique_2($iconBufferedImage, $index);
                $defaultListModel->addElement_1($this->icon[$index]);
            }
            $this->imageJList->setModel_1($defaultListModel);
            $this->updateOnPropertiesChange_0();
        } catch (\Throwable $jxN76265) {
            $jcN76265 = \JR::caught($jxN76265);
            if (($jcN76265 instanceof \java\lang\Exception)) {
                $e = $jcN76265;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->INIT, $e);
            } else {
                throw $jxN76265;
            }
        }
    }
    public function updateImage_0() {
        try {
            $bufferedImageArray = $this->getImageProcessorInput_0()->getBufferedImageArray_0();
            $tempBufferedImageArray = \JR::newArray(\count($bufferedImageArray), null);
            $index = 0;
            for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
                $indexedImageIcon = $this->imageJList->getModel_0()->getElementAt_1($index);
                $bufferedImage = \org\allbinary\media\image\ImageUtil::getInstance_0()->createBufferedImage_4($bufferedImageArray[$indexedImageIcon->getId_0()], $this->imageUnifierProperties->getImageUnifierCell_0()->getWidth_0(), $this->imageUnifierProperties->getImageUnifierCell_0()->getHeight_0(), false);
                $tempBufferedImageArray[$index] = $bufferedImage;
            }
            $totalImages = \JR::arith('MULTIPLY', $this->imageUnifierProperties->getRows_0(), $this->imageUnifierProperties->getColumns_0());
            $averageRatio = $this->imagesRatioUtil->getAverage_2($tempBufferedImageArray, $totalImages);
            $averageRatioString = \JN::toString_0(\JR::box('Double', $averageRatio));
            if ((\JS::length_0($averageRatioString) > 4)) {
                $averageRatioString = \JS::substring_2($averageRatioString, 0, 4);
            }
            $this->avgRatioJTextField->setText_1($averageRatioString);
            $this->fudgeItJButton->setEnabled_1(false);
            if ((!$this->imagesRatioUtil->isEqual_2($tempBufferedImageArray, $totalImages))) {
                if ($this->isImageFillIn) {
                    $this->fudgeItJButton->setEnabled_1(true);
                }
            }
            $this->updateImage_1($tempBufferedImageArray);
        } catch (\Throwable $jxN77214) {
            $jcN77214 = \JR::caught($jxN77214);
            if (($jcN77214 instanceof \java\lang\Exception)) {
                $e = $jcN77214;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'updateImage', $e);
            } else {
                throw $jxN77214;
            }
        }
    }
    public function updateImageWithFudgedImages_0() {
        try {
            $bufferedImageArray = $this->getImageProcessorInput_0()->getBufferedImageArray_0();
            $tempBufferedImageArray = \JR::newArray(\count($bufferedImageArray), null);
            $index = 0;
            for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
                $indexedImageIcon = $this->imageJList->getModel_0()->getElementAt_1($index);
                $bufferedImage = \org\allbinary\media\image\ImageUtil::getInstance_0()->createBufferedImage_4($bufferedImageArray[$indexedImageIcon->getId_0()], $this->imageUnifierProperties->getImageUnifierCell_0()->getWidth_0(), $this->imageUnifierProperties->getImageUnifierCell_0()->getHeight_0(), false);
                $tempBufferedImageArray[$index] = $bufferedImage;
            }
            $totalImages = \JR::arith('MULTIPLY', $this->imageUnifierProperties->getRows_0(), $this->imageUnifierProperties->getColumns_0());
            $averageRatio = $this->imagesRatioUtil->getAverage_2($tempBufferedImageArray, $totalImages);
            $fudgedBufferedImageArray = $this->imagesRatioUtil->fudge_3($tempBufferedImageArray, $totalImages, $averageRatio);
            $this->updateImage_1($fudgedBufferedImageArray);
        } catch (\Throwable $jxN78293) {
            $jcN78293 = \JR::caught($jxN78293);
            if (($jcN78293 instanceof \java\lang\Exception)) {
                $e = $jcN78293;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'updateImageWithFudgedImages', $e);
            } else {
                throw $jxN78293;
            }
        }
    }
    public function updateImage_1($tempBufferedImageArray) {
        $this->result = \org\allbinary\media\image\ImageUnifierUtil::getInstance_0()->getImage_2($tempBufferedImageArray, $this->imageUnifierProperties);
        $image = (new \org\allbinary\image\gui\ImageIcon())->jinit_ImageIcon_1($this->result);
        $label = (new \javax\swing\JLabel())->jinit_JLabel_1($image);
        $this->jScrollPane2->getViewport_0()->add_1($label);
        $this->updateUI_0();
    }
    public function updateOnPropertiesChange_0() {
        if (((((\JV::length_0($this->rowsJTextField->getText_0()) > 0) && (\JV::length_0($this->columnsJTextField->getText_0()) > 0)) && (\JV::length_0($this->cellWidthJTextField->getText_0()) > 0)) && (\JV::length_0($this->cellHeightJTextField->getText_0()) > 0))) {
            $this->imageUnifierProperties = (new \org\allbinary\media\image\ImageUnifierProperties())->jinit_ImageUnifierProperties_0();
            $this->imageUnifierProperties->setRows_1(\JR::box('Integer', $this->rowsJTextField->getText_0()));
            $this->imageUnifierProperties->setColumns_1(\JR::box('Integer', $this->columnsJTextField->getText_0()));
            $imageUnifierCell = (new \org\allbinary\media\image\ImageUnifierCell())->jinit_ImageUnifierCell_2(\JR::box('Integer', $this->cellWidthJTextField->getText_0()), \JR::box('Integer', $this->cellHeightJTextField->getText_0()));
            $this->imageUnifierProperties->setImageUnifierCell_1($imageUnifierCell);
            $cellRatio = (\JR::ddiv(((float) ($imageUnifierCell->getWidth_0())), $imageUnifierCell->getHeight_0()));
            $cellRatioString = \JN::toString_0(\JR::box('Double', $cellRatio));
            if ((\JS::length_0($cellRatioString) > 4)) {
                $cellRatioString = \JS::substring_2($cellRatioString, 0, 4);
            }
            $this->cellRatioJTextField->setText_1($cellRatioString);
            $this->updateImage_0();
        }
    }
    public function initComponents_0() {
        $commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        $this->jScrollPane1 = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->imageJList = (new \javax\swing\JList())->jinit_JList_0();
        $this->jScrollPane2 = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->jPanel1 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jButton1 = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->upJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->downJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->fudgeItJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->columnsJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->rowsJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel3 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->cellWidthJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel4 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->cellHeightJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel5 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->cellRatioJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel6 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->avgRatioJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jButton2 = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jButtonOrder = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(500, 375));
        $this->setPreferredSize_1((new \java\awt\Dimension())->jinit_Dimension_2(0, 0));
        $this->imageJList->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(50, 0));
        $this->jScrollPane1->setViewportView_1($this->imageJList);
        $this->jButton1->setText_1('Save');
        $this->jButton1->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1_1($this));
        $this->upJButton->setText_1('Up');
        $this->upJButton->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2_1($this));
        $this->downJButton->setText_1('Down');
        $this->downJButton->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3_1($this));
        $this->fudgeItJButton->setText_1('Fudge It!');
        $this->fudgeItJButton->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4_1($this));
        $this->jLabel2->setText_1('Columns:');
        $this->columnsJTextField->setText_1($commonPhoneStrings->TWO);
        $this->columnsJTextField->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5_1($this));
        $this->columnsJTextField->addPropertyChangeListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6_1($this));
        $this->columnsJTextField->addKeyListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7_1($this));
        $this->jLabel1->setText_1('Rows:');
        $this->rowsJTextField->setText_1($commonPhoneStrings->TWO);
        $this->rowsJTextField->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8_1($this));
        $this->jLabel3->setText_1('Cell Width:');
        $this->cellWidthJTextField->setText_1('200');
        $this->cellWidthJTextField->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9_1($this));
        $this->jLabel4->setText_1('Cell Height:');
        $this->cellHeightJTextField->setText_1('150');
        $this->cellHeightJTextField->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10_1($this));
        $this->jLabel5->setText_1('Cell Ratio:');
        $this->cellRatioJTextField->setEditable_1(false);
        $this->jLabel6->setText_1('Avg Image Ratio:');
        $this->avgRatioJTextField->setEditable_1(false);
        $this->jButton2->setText_1($this->commonStrings->UPDATE);
        $this->jButton2->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11_1($this));
        $this->jButtonOrder->setText_1('Order');
        $this->jButtonOrder->addActionListener_1((new \org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12())->jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12_1($this));
        $jPanel1Layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->jPanel1);
        $this->jPanel1->setLayout_1($jPanel1Layout);
        $jPanel1Layout->setHorizontalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $jPanel1Layout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->TRAILING)->addComponent_4($this->jButton1, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addGroup_1($jPanel1Layout->createSequentialGroup_0()->addComponent_4($this->upJButton, \javax\swing\GroupLayout::$PREFERRED_SIZE, 71, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 10, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->downJButton, \javax\swing\GroupLayout::$PREFERRED_SIZE, 70, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addComponent_5($this->fudgeItJButton, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, $jPanel1Layout->createSequentialGroup_0()->addComponent_1($this->jLabel3)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 99, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, $jPanel1Layout->createSequentialGroup_0()->addComponent_1($this->jLabel4)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 96, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addComponent_5($this->avgRatioJTextField, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->jLabel6, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->cellRatioJTextField, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->jLabel5, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->cellHeightJTextField, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->cellWidthJTextField, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->jButton2, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE)->addGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, $jPanel1Layout->createSequentialGroup_0()->addGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->jLabel2)->addComponent_1($this->jLabel1))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_4($this->rowsJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 103, \java\lang\Short::$MAX_VALUE)->addGroup_1($jPanel1Layout->createSequentialGroup_0()->addComponent_4($this->columnsJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 102, \java\lang\Short::$MAX_VALUE)->addGap_3(1, 1, 1))))->addComponent_4($this->jButtonOrder, \javax\swing\GroupLayout::$DEFAULT_SIZE, 151, \java\lang\Short::$MAX_VALUE))->addContainerGap_0()));
        $jPanel1Layout->setVerticalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($jPanel1Layout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->jButton1)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->upJButton)->addComponent_1($this->downJButton))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jButtonOrder)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->fudgeItJButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel2)->addComponent_4($this->columnsJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_4($this->rowsJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel3)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->cellWidthJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel4)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->cellHeightJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jButton2)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel5)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->cellRatioJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addGap_3(7, 7, 7)->addComponent_1($this->jLabel6)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->avgRatioJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addGap_3(66, 66, 66)));
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_4($this->jScrollPane1, \javax\swing\GroupLayout::$PREFERRED_SIZE, 84, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->jScrollPane2, \javax\swing\GroupLayout::$DEFAULT_SIZE, 527, \java\lang\Short::$MAX_VALUE)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $layout->createSequentialGroup_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->TRAILING)->addComponent_5($this->jPanel1, \javax\swing\GroupLayout::$Alignment->LEADING, 0, 445, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->jScrollPane2, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 445, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->jScrollPane1, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 445, \java\lang\Short::$MAX_VALUE))->addContainerGap_0()));
    }
    public function jButton2ActionPerformed_1($evt) {
        $this->updateOnPropertiesChange_0();
    }
    public function columnsJTextFieldKeyPressed_1($evt) {
    }
    public function columnsJTextFieldKeyTyped_1($evt) {
    }
    public function columnsJTextFieldPropertyChange_1($evt) {
    }
    public function fudgeItJButtonActionPerformed_1($evt) {
        $this->updateImageWithFudgedImages_0();
    }
    public function cellHeightJTextFieldActionPerformed_1($evt) {
        $this->updateOnPropertiesChange_0();
    }
    public function cellWidthJTextFieldActionPerformed_1($evt) {
        $this->updateOnPropertiesChange_0();
    }
    public function columnsJTextFieldActionPerformed_1($evt) {
        $this->updateOnPropertiesChange_0();
    }
    public function rowsJTextFieldActionPerformed_1($evt) {
        $this->updateOnPropertiesChange_0();
    }
    public function jButton1ActionPerformed_1($evt) {
        try {
            $fileArray = $this->imageProcessorInput->getFiles_0();
            $file = $fileArray[0];
            $filePath = $file->getAbsolutePath_0();
            $extensionIndex = \JS::indexOf_1($filePath, $this->imageStrings->PNG_EXTENSION);
            $filePath = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\JS::substring_2($filePath, 0, $extensionIndex))->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->UNDERSCORE)->appendint_1(\JR::d2i($this->imageUnifierProperties->getColumns_0()))->append_1('_By_')->appendint_1(\JR::d2i($this->imageUnifierProperties->getRows_0()))->append_1('_Unified')->append_1($this->imageStrings->PNG_EXTENSION)->toString_0();
            $this->logUtil->putF_3(('New File Path: ' . \JR::s($filePath)), $this, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $outputFile = (new \java\io\File())->jinit_File_1($filePath);
            \org\allbinary\media\image\ImagePersistanceUtil::getInstance_0()->saveWithBatik_2(\org\allbinary\logic\io\file\FileWrapperUtil::wrapFile_1($outputFile), $this->result);
        } catch (\Throwable $jxN87001) {
            $jcN87001 = \JR::caught($jxN87001);
            if (($jcN87001 instanceof \java\lang\Exception)) {
                $e = $jcN87001;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'jButton1ActionPerformed', $e);
            } else {
                throw $jxN87001;
            }
        }
    }
    public function downJButtonActionPerformed_1($evt) {
        $index = $this->imageJList->getSelectedIndex_0();
        $defaultListModel = $this->imageJList->getModel_0();
        if ((($index >= 0) && (\JR::i32($index + 1) < $defaultListModel->size_0()))) {
            $indexedImageIcon = $defaultListModel->remove_1($index);
            $defaultListModel->insertElementAt_2($indexedImageIcon, \JR::i32($index + 1));
            $this->imageJList->setSelectedIndex_1(\JR::i32($index + 1));
            $this->updateImage_0();
        }
    }
    public function upJButtonActionPerformed_1($evt) {
        $index = $this->imageJList->getSelectedIndex_0();
        if (($index > 0)) {
            $defaultListModel = $this->imageJList->getModel_0();
            $indexedImageIcon = $defaultListModel->remove_1($index);
            $defaultListModel->insertElementAt_2($indexedImageIcon, \JR::i32($index - 1));
            $this->imageJList->setSelectedIndex_1(\JR::i32($index - 1));
            $this->updateImage_0();
        }
    }
    public function jButtonOrderActionPerformed_1($evt) {
        $defaultListModel = $this->imageJList->getModel_0();
        $size = $defaultListModel->size_0();
        $last = \JR::i32($size - 1);
        $index = $last;
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $indexedImageIcon = $defaultListModel->remove_1($last);
            $defaultListModel->insertElementAt_2($indexedImageIcon, \JR::i32($last - $index));
        }
        if (($size > 0)) {
            $this->imageJList->setSelectedIndex_1(0);
            $this->updateImage_0();
        }
    }
    public function getImageProcessorInput_0() {
        return $this->imageProcessorInput;
    }
    public function setImageProcessorInput_1($imageProcessorInput) {
        $this->imageProcessorInput = $imageProcessorInput;
        $this->init_0();
    }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->jButton1ActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->upJButtonActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->downJButtonActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->fudgeItJButtonActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->columnsJTextFieldActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6 extends \java\lang\Object_ implements \java\beans\PropertyChangeListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6();
            $this->jouter = $jouter;
            return $this;
        }
        public function propertyChange_1($evt) {
            $this->jouter->columnsJTextFieldPropertyChange_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7 extends \java\awt\event\KeyAdapter {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7_1($jouter) {
            $this->jinit_KeyAdapter_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7();
            $this->jouter = $jouter;
            return $this;
        }
        public function keyPressed_1($evt) {
            $this->jouter->columnsJTextFieldKeyPressed_1($evt);
        }
        public function keyTyped_1($evt) {
            $this->jouter->columnsJTextFieldKeyTyped_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->rowsJTextFieldActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->cellWidthJTextFieldActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->cellHeightJTextFieldActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->jButton2ActionPerformed_1($evt);
        }
}

class ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12 = false;

    public static function jclinit() {
        if (self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12) {
            return;
        }
        self::$jci_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12 = true;
    }

    public function initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12() {
        return $this;
    }
        public function jinit_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->jButtonOrderActionPerformed_1($evt);
        }
}

\org\allbinary\image\gui\ImageUnifierJPanel::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_4::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_5::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_6::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_7::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_8::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_9::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_10::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_11::jclinit();
\org\allbinary\image\gui\ImageUnifierJPanel_ImageUnifierJPanel_Anon_initComponents_12::jclinit();

