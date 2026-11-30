<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLConfiguration extends \java\lang\Object_ {
    public $logUtil = null;
    public $FILE = null;
    public $commonStrings = null;
    public $tsUtil = null;
    public $opengl = false;
    public $type = null;
    public $imageColor = null;
    public $color = null;
    public $versionSelector = null;
    public static $jci_OpenGLConfiguration = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLConfiguration) {
            return;
        }
        self::$jci_OpenGLConfiguration = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_OpenGLConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->FILE = 'OpenGLConfiguration.dat';
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->opengl = false;
        $this->type = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL_AS_GAME_THREAD;
        $this->imageColor = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->IMAGE_COLOR_DEPTH_4444;
        $this->color = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->IMAGE_COLOR_DEPTH_4444;
        $this->versionSelector = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL_AUTO_SELECT;
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\graphics\opengles\OpenGLConfiguration())->jinit_OpenGLConfiguration_0();
        }
        return self::$instance;
    }
    public function jinit_OpenGLConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLConfiguration();
        try {
            if (\org\allbinary\logic\io\file\FileFactory::getInstance_0()->isFile_1($this->FILE)) {
                $this->read_0();
            } else {
                $this->write_0();
            }
        } catch (\Throwable $jxN72861) {
            $jcN72861 = \JR::caught($jxN72861);
            if (($jcN72861 instanceof \java\lang\Exception)) {
                $e = $jcN72861;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN72861;
            }
        }
        return $this;
    }
    public function read_0() {
        $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        $fileInputStreamFactory = \org\allbinary\logic\io\FileStreamFactory::getInstance_0();
        $fileInputStream = $fileInputStreamFactory->getFileInputStreamInstance_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $this->FILE);
        $dataInputStream = (new \java\io\DataInputStream())->jinit_DataInputStream_1($fileInputStream);
        $openGLValue = $dataInputStream->readInt_0();
        if (($openGLValue == 0)) {
            $this->setOpenGL_1(false);
        } else if (($openGLValue == 1)) {
            $this->setOpenGL_1(true);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Invalid OpenGL Setting'));
        }
        $version = $dataInputStream->readUTF_0();
        if (($this->tsUtil->compareTo_2($version, $openGLFeatureFactory->OPENGL_AUTO_SELECT->getName_0()) == 0)) {
            $this->setVersionSelector_1($openGLFeatureFactory->OPENGL_AUTO_SELECT);
        } else if (($this->tsUtil->compareTo_2($version, $openGLFeatureFactory->OPENGL_MINIMUM->getName_0()) == 0)) {
            $this->setVersionSelector_1($openGLFeatureFactory->OPENGL_MINIMUM);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('OpenGLConfiguration: Error reading version selector: ' . \JR::s($version))));
        }
        $type = $dataInputStream->readUTF_0();
        if (($this->tsUtil->compareTo_2($type, $openGLFeatureFactory->OPENGL_AS_GAME_THREAD->getName_0()) == 0)) {
            $this->setType_1($openGLFeatureFactory->OPENGL_AS_GAME_THREAD);
        } else if (($this->tsUtil->compareTo_2($type, $openGLFeatureFactory->OPENGL_AND_GAME_HAVE_DIFFERENT_THREADS->getName_0()) == 0)) {
            $this->setType_1($openGLFeatureFactory->OPENGL_AND_GAME_HAVE_DIFFERENT_THREADS);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('OpenGLConfiguration: Error reading image color'));
        }
        $imageColor = $dataInputStream->readUTF_0();
        if (($this->tsUtil->compareTo_2($imageColor, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444->getName_0()) == 0)) {
            $this->setImageColor_1($openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444);
        } else if (($this->tsUtil->compareTo_2($imageColor, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444->getName_0()) == 0)) {
            $this->setImageColor_1($openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444);
        } else if (($this->tsUtil->compareTo_2($imageColor, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444->getName_0()) == 0)) {
            $this->setImageColor_1($openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('OpenGLConfiguration: Error reading image color: ' . \JR::s($imageColor))));
        }
        $color = $dataInputStream->readUTF_0();
        if (($this->tsUtil->compareTo_2($color, $openGLFeatureFactory->OPENGL_COLOR_DEPTH_4444->getName_0()) == 0)) {
            $this->setColor_1($openGLFeatureFactory->OPENGL_COLOR_DEPTH_4444);
        } else if (($this->tsUtil->compareTo_2($color, $openGLFeatureFactory->OPENGL_COLOR_DEPTH_565->getName_0()) == 0)) {
            $this->setColor_1($openGLFeatureFactory->OPENGL_COLOR_DEPTH_565);
        } else if (($this->tsUtil->compareTo_2($color, $openGLFeatureFactory->OPENGL_COLOR_DEPTH_8888->getName_0()) == 0)) {
            $this->setColor_1($openGLFeatureFactory->OPENGL_COLOR_DEPTH_8888);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('OpenGLConfiguration: Error reading color: ' . \JR::s($color))));
        }
        \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Read Configuration: ' . \JR::s($this->toString_0())), $this, 'read');
    }
    public function write_0() {
        $closeable = \org\allbinary\logic\io\NullCloseable::$NULL_CLOSEABLE;
        try {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Write Configuration: ' . \JR::s($this->toString_0())), $this, 'write');
            $fileInputStreamFactory = \org\allbinary\logic\io\FileStreamFactory::getInstance_0();
            $fileOutputStream = $fileInputStreamFactory->getFileOutputStreamInstance_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $this->FILE);
            $dataOutputStream = (new \org\allbinary\logic\io\AbDataOutputStream())->jinit_AbDataOutputStream_1($fileOutputStream);
            $closeable = $dataOutputStream;
            if ($this->isOpenGL_0()) {
                $dataOutputStream->writeInt_1(1);
            } else {
                $dataOutputStream->writeInt_1(0);
            }
            $dataOutputStream->writeUTF_1($this->getVersionSelector_0()->getName_0());
            $dataOutputStream->writeUTF_1($this->getType_0()->getName_0());
            $dataOutputStream->writeUTF_1($this->getImageColor_0()->getName_0());
            $dataOutputStream->writeUTF_1($this->getColor_0()->getName_0());
            $dataOutputStream->flush_0();
        } catch (\Throwable $jxN75081) {
            $jcN75081 = \JR::caught($jxN75081);
            if (($jcN75081 instanceof \java\lang\Exception)) {
                $e = $jcN75081;
            throw \JR::t($e);
            } else {
                throw $jxN75081;
            }
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($closeable);
        }
    }
    public function init_0() {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        if (\org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->isChangedFeature_1(\org\allbinary\game\configuration\feature\MainFeatureFactory::getInstance_0()->STATIC)) {
            $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
            if ($this->isOpenGL_0()) {
                if ((($features->isFeature_1($openGLFeatureFactory->OPENGL_2D) || $features->isFeature_1($openGLFeatureFactory->OPENGL_3D)) || $features->isFeature_1($openGLFeatureFactory->OPENGL_2D_AND_3D))) {
                    if ((!$features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL))) {
                        $this->logUtil->putF_3('Turning on OpenGL as Default', $this, $this->commonStrings->INIT);
                        $features->addDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL);
                        $this->logUtil->putF_3(('Using OpenGL Type Feature: ' . \JR::str($this->getType_0())), $this, $this->commonStrings->INIT);
                        $features->addDefault_1($this->getType_0());
                        $this->logUtil->putF_3(('Using OpenGL ImageColor Feature: ' . \JR::str($this->getImageColor_0())), $this, $this->commonStrings->INIT);
                        $features->addDefault_1($this->getImageColor_0());
                        $this->logUtil->putF_3(('Using OpenGL Color Feature: ' . \JR::str($this->getColor_0())), $this, $this->commonStrings->INIT);
                        $features->addDefault_1($this->getColor_0());
                        $this->logUtil->putF_3(('Using OpenGL Version Selector Feature: ' . \JR::str($this->getVersionSelector_0())), $this, $this->commonStrings->INIT);
                        $features->addDefault_1($this->getVersionSelector_0());
                    }
                } else {
                    $this->logUtil->putF_3('OpenGL is enabled, but this game does not support OpenGL (Probably from installing with the same package name from a game that had OpenGL available)', $this, $this->commonStrings->INIT);
                }
            } else {
                $this->logUtil->putF_3('OpenGL is Off', $this, $this->commonStrings->INIT);
            }
        } else {
            if (($this->isOpenGL_0() && (!$features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL)))) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3('OpenGL is set but not Enabled since statics where not cleared (Reboot or Complete exit is Required)', $this, $this->commonStrings->INIT);
            }
        }
        \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->toString_0(), $this, $this->commonStrings->INIT);
    }
    public function update_2($gameFeature, $colorLocked) {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        $modified = false;
        if ((\JR::same($gameFeature, $openGLFeatureFactory->OPENGL))) {
            if ($features->isFeature_1($gameFeature)) {
                if ((!$this->isOpenGL_0())) {
                    $this->setOpenGL_1(true);
                    $modified = true;
                }
            } else {
                if ($this->isOpenGL_0()) {
                    $this->setOpenGL_1(false);
                    $modified = true;
                }
            }
        }
        if (((\JR::same($gameFeature, $openGLFeatureFactory->OPENGL_AND_GAME_HAVE_DIFFERENT_THREADS)) || (\JR::same($gameFeature, $openGLFeatureFactory->OPENGL_AS_GAME_THREAD)))) {
            if ($features->isFeature_1($gameFeature)) {
                if (($gameFeature !== $this->getType_0())) {
                    $this->setType_1($gameFeature);
                    $modified = true;
                }
            }
        }
        if ((((\JR::same($gameFeature, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444)) || (\JR::same($gameFeature, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_565))) || (\JR::same($gameFeature, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_8888)))) {
            if ($features->isFeature_1($gameFeature)) {
                if (($this->getImageColor_0() !== $gameFeature)) {
                    $this->setImageColor_1($gameFeature);
                    if ($colorLocked) {
                        if ((\JR::same($gameFeature, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444))) {
                            $this->setColor_1($openGLFeatureFactory->OPENGL_COLOR_DEPTH_4444);
                        } else if ((\JR::same($gameFeature, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_565))) {
                            $this->setColor_1($openGLFeatureFactory->OPENGL_COLOR_DEPTH_565);
                        } else if ((\JR::same($gameFeature, $openGLFeatureFactory->IMAGE_COLOR_DEPTH_8888))) {
                            $this->setColor_1($openGLFeatureFactory->OPENGL_COLOR_DEPTH_8888);
                        }
                    }
                    $modified = true;
                }
            }
        }
        if ((((\JR::same($gameFeature, $openGLFeatureFactory->OPENGL_COLOR_DEPTH_4444)) || (\JR::same($gameFeature, $openGLFeatureFactory->OPENGL_COLOR_DEPTH_565))) || (\JR::same($gameFeature, $openGLFeatureFactory->OPENGL_COLOR_DEPTH_8888)))) {
            if ($features->isFeature_1($gameFeature)) {
                if (($this->getColor_0() !== $gameFeature)) {
                    $this->setColor_1($gameFeature);
                    $modified = true;
                }
            }
        }
        if (((\JR::same($gameFeature, $openGLFeatureFactory->OPENGL_AUTO_SELECT)) || (\JR::same($gameFeature, $openGLFeatureFactory->OPENGL_MINIMUM)))) {
            if ($features->isFeature_1($gameFeature)) {
                $this->setVersionSelector_1($gameFeature);
            }
            $modified = true;
        }
        if ($modified) {
            $this->write_0();
        }
    }
    public function setOpenGL_1($opengl) {
        $this->opengl = $opengl;
    }
    public function isOpenGL_0() {
        return $this->opengl;
    }
    public function setImageColor_1($imageColor) {
        $this->imageColor = $imageColor;
    }
    public function getImageColor_0() {
        return $this->imageColor;
    }
    public function setColor_1($color) {
        $this->color = $color;
    }
    public function getColor_0() {
        return $this->color;
    }
    public function setVersionSelector_1($versionSelector) {
        $this->versionSelector = $versionSelector;
    }
    public function getVersionSelector_0() {
        return $this->versionSelector;
    }
    public function setType_1($type) {
        $this->type = $type;
    }
    public function getType_0() {
        return $this->type;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $stringBuffer->append_1(' isOpenGL: ');
        $stringBuffer->appendboolean_1($this->isOpenGL_0());
        $stringBuffer->append_1(' VersionSelector: ');
        $stringBuffer->append_1($stringUtil->toString_1($this->getVersionSelector_0()));
        $stringBuffer->append_1(' Type: ');
        $stringBuffer->append_1($stringUtil->toString_1($this->getType_0()));
        $stringBuffer->append_1(' Image Color: ');
        $stringBuffer->append_1($stringUtil->toString_1($this->getImageColor_0()));
        $stringBuffer->append_1(' Color: ');
        $stringBuffer->append_1($stringUtil->toString_1($this->getColor_0()));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\graphics\opengles\OpenGLConfiguration::jclinit();

