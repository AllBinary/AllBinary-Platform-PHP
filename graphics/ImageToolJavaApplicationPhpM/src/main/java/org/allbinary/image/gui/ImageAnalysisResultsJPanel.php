<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class ImageAnalysisResultsJPanel extends \javax\swing\JPanel {
    public $avgBlueJTextField = null;
    public $avgGreenJTextField = null;
    public $avgRedJTextField = null;
    public $jComboBox1 = null;
    public $jLabel1 = null;
    public $jLabel10 = null;
    public $jLabel11 = null;
    public $jLabel12 = null;
    public $jLabel13 = null;
    public $jLabel2 = null;
    public $jLabel3 = null;
    public $jLabel4 = null;
    public $jLabel5 = null;
    public $jLabel6 = null;
    public $jLabel7 = null;
    public $jLabel8 = null;
    public $jLabel9 = null;
    public $matchingPixelsJTextField = null;
    public $maxBlueJTextField = null;
    public $maxGreenJTextField = null;
    public $maxRedJTextField = null;
    public $minBlueJTextField = null;
    public $minGreenJTextField = null;
    public $minRedJTextField = null;
    public $percentMatchingJTextField = null;
    public $totalPixelsJTextField = null;
    public static $jci_ImageAnalysisResultsJPanel = false;

    public static function jclinit() {
        if (self::$jci_ImageAnalysisResultsJPanel) {
            return;
        }
        self::$jci_ImageAnalysisResultsJPanel = true;
    }

    public function initFields_ImageAnalysisResultsJPanel() {
        return $this;
    }
    public function jinit_ImageAnalysisResultsJPanel_1($imageAnalysisResultsArray) {
        $this->jinit_JPanel_0();
        $this->initFields_ImageAnalysisResultsJPanel();
        $this->initComponents_0();
        $imageAnalysisResults = $imageAnalysisResultsArray[0];
        $this->updateImageColorRangeResults_1($imageAnalysisResults);
        return $this;
    }
    public function initComponents_0() {
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel3 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->percentMatchingJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->totalPixelsJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->matchingPixelsJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jComboBox1 = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->jLabel4 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel5 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel6 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel7 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->avgRedJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->avgGreenJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->avgBlueJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->minGreenJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel8 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel9 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel10 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->minRedJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->minBlueJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel11 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel12 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel13 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->maxRedJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->maxGreenJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->maxBlueJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel1->setText_1('Matching Pixels:');
        $this->jLabel2->setText_1('Total Pixels:');
        $this->jLabel3->setText_1('Percent Matching:');
        $this->percentMatchingJTextField->setEditable_1(false);
        $this->totalPixelsJTextField->setEditable_1(false);
        $this->matchingPixelsJTextField->setEditable_1(false);
        $this->jComboBox1->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1(\JR::arr([\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ONE])));
        $this->jComboBox1->setEnabled_1(false);
        $this->jLabel4->setText_1('Image:');
        $this->jLabel5->setText_1('Average Red:');
        $this->jLabel6->setText_1('Average Green:');
        $this->jLabel7->setText_1('Average Blue:');
        $this->avgRedJTextField->setEditable_1(false);
        $this->avgGreenJTextField->setEditable_1(false);
        $this->avgBlueJTextField->setEditable_1(false);
        $this->minGreenJTextField->setEditable_1(false);
        $this->jLabel8->setText_1('Min Red:');
        $this->jLabel9->setText_1('Min Green:');
        $this->jLabel10->setText_1('Min Blue:');
        $this->minRedJTextField->setEditable_1(false);
        $this->minBlueJTextField->setEditable_1(false);
        $this->jLabel11->setText_1('Max Red:');
        $this->jLabel12->setText_1('Max Green:');
        $this->jLabel13->setText_1('Max Blue:');
        $this->maxRedJTextField->setEditable_1(false);
        $this->maxGreenJTextField->setEditable_1(false);
        $this->maxBlueJTextField->setEditable_1(false);
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->jLabel3)->addComponent_1($this->jLabel2)->addComponent_1($this->jLabel1)->addComponent_1($this->jLabel5)->addComponent_1($this->jLabel6)->addComponent_1($this->jLabel7)->addComponent_1($this->jLabel4))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_4($this->jComboBox1, \javax\swing\GroupLayout::$PREFERRED_SIZE, 81, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->avgBlueJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 81, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->avgGreenJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 81, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->avgRedJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 81, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->totalPixelsJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 81, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->percentMatchingJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 81, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->matchingPixelsJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 81, \java\lang\Short::$MAX_VALUE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->jLabel12)->addComponent_1($this->jLabel13)->addComponent_1($this->jLabel8)->addComponent_1($this->jLabel9)->addComponent_1($this->jLabel10)->addComponent_1($this->jLabel11))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_4($this->minRedJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 82, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->maxGreenJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 82, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->minGreenJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 82, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->minBlueJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 82, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->maxRedJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 82, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->maxBlueJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 82, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addContainerGap_2(18, \java\lang\Short::$MAX_VALUE)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel4)->addComponent_4($this->jComboBox1, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_4($this->matchingPixelsJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel8)->addComponent_4($this->minRedJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel2)->addComponent_4($this->totalPixelsJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel9)->addComponent_4($this->minGreenJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel3)->addComponent_4($this->percentMatchingJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel10)->addComponent_4($this->minBlueJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel5)->addComponent_4($this->avgRedJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel11)->addComponent_4($this->maxRedJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel6)->addComponent_4($this->avgGreenJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->maxGreenJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel12))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel7)->addComponent_4($this->avgBlueJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel13)->addComponent_4($this->maxBlueJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))));
    }
    public function updateImageColorRangeResults_1($imageAnalysisResults) {
        $imageColorRangeResults = $imageAnalysisResults->getImageColorRangeResults_0();
        $this->matchingPixelsJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorRangeResults->getMatchingPixelsChecked_0())));
        $this->totalPixelsJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorRangeResults->getTotalPixelsChecked_0())));
        $this->percentMatchingJTextField->setText_1(\JN::toString_0(\JR::box('Float', $imageColorRangeResults->getPercent_0())));
        $imageColorResults = $imageAnalysisResults->getImageColorResults_0();
        $this->avgRedJTextField->setText_1(\JN::toString_0(\JR::box('Float', $imageColorResults->getColorAverage_0()->getAvgRed_0())));
        $this->avgGreenJTextField->setText_1(\JN::toString_0(\JR::box('Float', $imageColorResults->getColorAverage_0()->getAvgGreen_0())));
        $this->avgBlueJTextField->setText_1(\JN::toString_0(\JR::box('Float', $imageColorResults->getColorAverage_0()->getAvgBlue_0())));
        $this->minRedJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorResults->getColorRange_0()->getMinRed_0())));
        $this->minGreenJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorResults->getColorRange_0()->getMinGreen_0())));
        $this->minBlueJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorResults->getColorRange_0()->getMinBlue_0())));
        $this->maxRedJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorResults->getColorRange_0()->getMaxRed_0())));
        $this->maxGreenJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorResults->getColorRange_0()->getMaxGreen_0())));
        $this->maxBlueJTextField->setText_1(\JN::toString_0(\JR::box('Long', $imageColorResults->getColorRange_0()->getMaxBlue_0())));
    }
}

\org\allbinary\image\gui\ImageAnalysisResultsJPanel::jclinit();

