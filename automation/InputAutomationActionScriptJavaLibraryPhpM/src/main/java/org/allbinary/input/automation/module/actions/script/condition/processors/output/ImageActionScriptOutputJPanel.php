<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\actions\script\condition\processors\output;

class ImageActionScriptOutputJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $capturedImageActionScriptOutputInterface = null;
    public $capturedImageActionJButton = null;
    public $capturedImageActionJDialog = null;
    public $displayJCheckBox = null;
    public $itemTypesJList = null;
    public $jLabel1 = null;
    public $jScrollPane1 = null;
    public $okJButton = null;
    public $saveJCheckBox = null;
    public $titleJLabel = null;
    public static $jci_ImageActionScriptOutputJPanel = false;

    public static function jclinit() {
        if (self::$jci_ImageActionScriptOutputJPanel) {
            return;
        }
        self::$jci_ImageActionScriptOutputJPanel = true;
    }

    public function initFields_ImageActionScriptOutputJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ImageActionScriptOutputJPanel_1($capturedImageActionScriptOutputInterface) {
        $this->jinit_JPanel_0();
        $this->initFields_ImageActionScriptOutputJPanel();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        $this->capturedImageActionScriptOutputInterface = $capturedImageActionScriptOutputInterface;
        $this->set_0();
        return $this;
    }
    public function set_0() {
        $this->setImageTypeJlistModel_0();
        $imageTypes = $this->capturedImageActionScriptOutputInterface->getImageTypes_0();
        $vector = $imageTypes->getVector_0();
        $selectedArray = \JR::newArray($vector->size_0(), 0);
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $imageType = $vector->get_1($index);
            $selectedArray[\JR::postInc($index, +1, 'INT')] = $imageType->getIndex_0();
        }
        $this->itemTypesJList->setSelectedIndices_1($selectedArray);
        if ($this->capturedImageActionScriptOutputInterface->isSaved_0()) {
            $this->saveJCheckBox->setSelected_1(true);
        }
        if ($this->capturedImageActionScriptOutputInterface->isSaved_0()) {
            $this->displayJCheckBox->setSelected_1(true);
        }
        $this->capturedImageActionScriptOutputInterface->log_0();
    }
    public function update_0() {
        $anyType = $this->itemTypesJList->getSelectedValues_0();
        $imageTypes = \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageTypes::valueOf_1($anyType);
        $this->capturedImageActionScriptOutputInterface->setImageTypes_1($imageTypes);
        if ($this->saveJCheckBox->isSelected_0()) {
            $this->capturedImageActionScriptOutputInterface->setSaved_1(true);
        } else {
            $this->capturedImageActionScriptOutputInterface->setSaved_1(false);
        }
        if ($this->displayJCheckBox->isSelected_0()) {
            $this->capturedImageActionScriptOutputInterface->setDisplay_1(true);
        } else {
            $this->capturedImageActionScriptOutputInterface->setDisplay_1(false);
        }
        $this->capturedImageActionScriptOutputInterface->log_0();
    }
    public function setImageTypeJlistModel_0() {
        $defaultListModel = (new \org\allbinary\input\automation\module\actions\script\condition\processors\output\DefaultListModel())->jinit_DefaultListModel_0();
        $vector = \org\allbinary\input\media\image\InputImageType::getAllAsVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $imageType = $vector->get_1($index);
            $defaultListModel->addElement_1($imageType->getName_0());
        }
        $this->itemTypesJList->setModel_1($defaultListModel);
    }
    public function getCapturedImageActionJDialog_0() {
        return $this->capturedImageActionJDialog;
    }
    public function setCapturedImageActionJDialog_1($capturedImageActionJDialog) {
        $this->capturedImageActionJDialog = $capturedImageActionJDialog;
    }
    public function initComponents_0() {
        $this->capturedImageActionJDialog = (new \javax\swing\JDialog())->jinit_JDialog_0();
        $this->titleJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->okJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->saveJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->displayJCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->jScrollPane1 = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->itemTypesJList = (new \javax\swing\JList())->jinit_JList_0();
        $this->capturedImageActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->capturedImageActionJDialog->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(250, 250));
        $this->titleJLabel->setText_1('Image Output Options');
        $this->okJButton->setText_1('OK');
        $this->okJButton->addActionListener_1((new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1())->jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1_1($this));
        $this->saveJCheckBox->setText_1('Save To File');
        $this->saveJCheckBox->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->saveJCheckBox->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->displayJCheckBox->setText_1('Display');
        $this->displayJCheckBox->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->displayJCheckBox->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->displayJCheckBox->addActionListener_1((new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2())->jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2_1($this));
        $this->itemTypesJList->setModel_1((new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3())->jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3_0());
        $this->jScrollPane1->setViewportView_1($this->itemTypesJList);
        $capturedImageActionJDialogLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->capturedImageActionJDialog->getContentPane_0());
        $this->capturedImageActionJDialog->getContentPane_0()->setLayout_1($capturedImageActionJDialogLayout);
        $capturedImageActionJDialogLayout->setHorizontalGroup_1($capturedImageActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($capturedImageActionJDialogLayout->createSequentialGroup_0()->addGroup_1($capturedImageActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($capturedImageActionJDialogLayout->createSequentialGroup_0()->addGap_3(61, 61, 61)->addComponent_1($this->titleJLabel))->addGroup_1($capturedImageActionJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($capturedImageActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($capturedImageActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->displayJCheckBox)->addComponent_2($this->saveJCheckBox, \javax\swing\GroupLayout::$Alignment->TRAILING))->addGroup_1($capturedImageActionJDialogLayout->createSequentialGroup_0()->addGap_3(84, 84, 84)->addComponent_1($this->okJButton))))->addGroup_1($capturedImageActionJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addComponent_4($this->jScrollPane1, \javax\swing\GroupLayout::$DEFAULT_SIZE, 216, \java\lang\Short::$MAX_VALUE)))->addContainerGap_0()));
        $capturedImageActionJDialogLayout->setVerticalGroup_1($capturedImageActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($capturedImageActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->titleJLabel)->addGap_3(5, 5, 5)->addComponent_4($this->jScrollPane1, \javax\swing\GroupLayout::$DEFAULT_SIZE, 105, \java\lang\Short::$MAX_VALUE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->saveJCheckBox)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->displayJCheckBox)->addGap_3(9, 9, 9)->addComponent_1($this->okJButton)->addContainerGap_0()));
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(100, 0));
        $this->capturedImageActionJButton->setText_1('Edit');
        $this->capturedImageActionJButton->addActionListener_1((new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4())->jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4_1($this));
        $this->jLabel1->setText_1('Capture Image:');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->jLabel1)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->capturedImageActionJButton)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_1($this->capturedImageActionJButton)));
    }
    public function displayJCheckBoxActionPerformed_1($evt) {
    }
    public function okJButtonActionPerformed_1($evt) {
        $this->update_0();
        $this->getCapturedImageActionJDialog_0()->setVisible_1(false);
    }
    public function capturedImageActionJButtonActionPerformed_1($evt) {
        $this->getCapturedImageActionJDialog_0()->setVisible_1(true);
    }
}

class ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->okJButtonActionPerformed_1($evt);
        }
}

class ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->displayJCheckBoxActionPerformed_1($evt);
        }
}

class ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3 extends \javax\swing\AbstractListModel {
    public $strings = null;
    public static $jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3_0() {
            $this->jinit_AbstractListModel_0();
            $this->initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3();
            $this->strings = \JR::arr(['Item 1', 'Item 2', 'Item 3', 'Item 4', 'Item 5']);
            return $this;
        }
        public function getSize_0() {
            return \count($this->strings);
        }
        public function getElementAt_1($i) {
            return $this->strings[$i];
        }
}

class ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->capturedImageActionJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel::jclinit();
\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputJPanel_ImageActionScriptOutputJPanel_Anon_initComponents_4::jclinit();

