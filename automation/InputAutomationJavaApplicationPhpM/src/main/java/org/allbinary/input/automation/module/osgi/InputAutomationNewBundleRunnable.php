<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\osgi;

class InputAutomationNewBundleRunnable extends \java\lang\Object_ implements \org\allbinary\thread\RunnableInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $inputAutomationBundleActivator = null;
    public $running = false;
    public $fileBasicArrayList = null;
    public static $jci_InputAutomationNewBundleRunnable = false;
    public static $FILE = 'file:';
    public static $JAR_DIR_PROP = 'org.knopflerfish.gosg.jars';
    public static $INPUT_AUTMATION_MODULE_BUNDLE_JAR_PATH = 'ia/auto';
    public static $MODULES_START_LEVEL = 8;

    public static function jclinit() {
        if (self::$jci_InputAutomationNewBundleRunnable) {
            return;
        }
        self::$jci_InputAutomationNewBundleRunnable = true;
    }

    public function initFields_InputAutomationNewBundleRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationNewBundleRunnable_1($inputAutomationBundleActivator) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationNewBundleRunnable();
        $this->inputAutomationBundleActivator = $inputAutomationBundleActivator;
        $this->fileBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function setThread_1($thread) {
    }
    public function isRunning_0() {
        return $this->running;
    }
    public function setRunning_1($running) {
        $this->running = $running;
    }
    public function updateModules_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'updateModules');
        $list = $this->findNewModules_0();
        $size = $list->size_0();
        $bundle = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $bundle = $this->install_1($list->get_1($index));
            if (($bundle !== null)) {
                $bundle->start_1(self::$MODULES_START_LEVEL);
            }
        }
    }
    public function getAllJarSymbolicNameHashMap_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getAllJarSymbolicNameHashMap');
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $jarFileBasicArrayList = $this->getJarModuleFileBasicArrayList_0();
        $this->logUtil->putF_3(('Jar Module Files: ' . \JR::str($jarFileBasicArrayList)), $this, 'getAllJarSymbolicNameHashMap');
        $size = $jarFileBasicArrayList->size_0();
        $file = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $file = $jarFileBasicArrayList->get_1($index);
            if ((!$file->isDirectory_0())) {
                $fileInputStream = (new \java\io\FileInputStream())->jinit_FileInputStream_1($file);
                $jarInputStream = (new \java\util\jar\JarInputStream())->jinit_JarInputStream_1($fileInputStream);
                $manifest = $jarInputStream->getManifest_0();
                if (($manifest === null)) {
                } else {
                    $symbolicName = $manifest->getMainAttributes_0()->getValue_1(\org\osgi\framework\Constants_jstatics::$BUNDLE_SYMBOLICNAME);
                    if (($symbolicName !== null)) {
                        $hashMap->put_2($symbolicName, (new \java\net\URL())->jinit_URL_1((\JR::s(self::$FILE) . \JR::s($file->getAbsolutePath_0()))));
                    }
                }
            }
        }
        return $hashMap;
    }
    public function getJarModuleFileBasicArrayList_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getJarModuleFileBasicArrayList');
        $baseJarPath = \java\lang\System::getProperty_1(self::$JAR_DIR_PROP);
        if (\JS::startsWith_1($baseJarPath, self::$FILE)) {
            $baseJarPath = \JS::substring_1($baseJarPath, \JS::length_0(self::$FILE));
        }
        $jarFileFilter = \org\allbinary\logic\io\file\filter\BasicFileFilterUtil::getInstance_1('.jar');
        $path = (\JR::s($baseJarPath) . \JR::s(self::$INPUT_AUTMATION_MODULE_BUNDLE_JAR_PATH));
        $this->logUtil->putF_3(('Path: ' . \JR::s($path)), $this, 'getJarModuleFileBasicArrayList');
        $file = (new \java\io\File())->jinit_File_1($path);
        $this->logUtil->putF_3(((('File: ' . \JR::s($file->getAbsolutePath_0())) . ' isDirectory: ') . \JR::bstr($file->isDirectory_0())), $this, 'getJarModuleFileBasicArrayList');
        return \org\allbinary\logic\io\file\directory\SubDirectory::getInstance_0()->search_2($jarFileFilter, \org\allbinary\logic\io\file\FileWrapperUtil::wrapFile_1($file));
    }
    public function getInstalledJarSymbolicNameBasicArrayList_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getInstalledJarSymbolicNameBasicArrayList');
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $bundleContext = \bundle\input\automation\InputAutomationBundleActivator::getBundleContext_0();
        $bundleArray = $bundleContext->getBundles_0();
        if (($bundleArray !== null)) {
            $this->logUtil->putF_3(('bundleArray: ' . (\count($bundleArray))), $this, 'getInputAutomationModuleServices');
            $index = 0;
            for (; ($index < \count($bundleArray)); $index = \JR::i32($index + 1)) {
                $bundle = $bundleArray[$index];
                $vector->add_1($bundle->getSymbolicName_0());
            }
        }
        return $vector;
    }
    public function isInstalled_1($symbolicName) {
        $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::s($symbolicName)), $this, 'isInstalled');
        $list = $this->getInstalledJarSymbolicNameBasicArrayList_0();
        $size = $list->size_0();
        $nextSymbolicName = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextSymbolicName = $list->get_1($index);
            if ((\JS::compareTo_1($nextSymbolicName, $symbolicName) == 0)) {
                return true;
            }
        }
        return false;
    }
    public function findNewModules_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'findNewModules');
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $hashMap = $this->getAllJarSymbolicNameHashMap_0();
        $this->logUtil->putF_3(('All: ' . \JR::str($hashMap)), $this, 'findNewModules');
        $set = $hashMap->keySet_0();
        $symbolicNameArray = $set->toArray_0();
        $size = \count($symbolicNameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $symbolicName = $symbolicNameArray[$index];
            if ((!$this->isInstalled_1($symbolicName))) {
                $vector->add_1($hashMap->get_1($symbolicName));
            }
        }
        return $vector;
    }
    public function install_1($url) {
        $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::str($url)), $this, 'install');
        $bundleContext = \bundle\input\automation\InputAutomationBundleActivator::getBundleContext_0();
        return $bundleContext->installBundle_1($url->toString_0());
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->RUN);
            $this->setRunning_1(true);
            $timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1000);
            while ($this->isRunning_0()) {
                $timeHelper->setStartTimeTNT_0();
                $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
                $this->updateModules_0();
                break;
            }
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN77107) {
            $jcN77107 = \JR::caught($jxN77107);
            if (($jcN77107 instanceof \java\lang\Exception)) {
                $e = $jcN77107;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN77107;
            }
        }
    }
}

\org\allbinary\input\automation\module\osgi\InputAutomationNewBundleRunnable::jclinit();

