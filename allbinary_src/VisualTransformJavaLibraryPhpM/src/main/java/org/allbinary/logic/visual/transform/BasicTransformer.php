<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform;

class BasicTransformer extends \org\allbinary\logic\visual\transform\AbTransformer {
    public $logUtil = null;
    public $streamUtil = null;
    public $abeClientInformation = null;
    public static $jci_BasicTransformer = false;

    public static function jclinit() {
        if (self::$jci_BasicTransformer) {
            return;
        }
        self::$jci_BasicTransformer = true;
    }

    public function initFields_BasicTransformer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->streamUtil = \org\allbinary\logic\io\StreamUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicTransformer_2($abeClientInformation, $transformInfoInterface) {
        $this->jinit_AbTransformer_1($transformInfoInterface);
        $this->initFields_BasicTransformer();
        $this->abeClientInformation = $abeClientInformation;
        $this->setTemplateAsInputStream_0();
        return $this;
    }
    public function setEncryptedTemplateFileAsInputStream_1($file) {
        $outputStream = null;
        $inputStream = null;
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $inputStream = \org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($file);
            $outputStream = $this->streamUtil->get_3($inputStream, $outputStream, \JR::newArray(16384, 0));
            $abCrypt = (new \org\allbinary\logic\control\crypt\jcehelper\AbCrypt())->jinit_AbCrypt_2(\org\allbinary\logic\control\crypt\jcehelper\KeySpecFactory::$DESEDE, \org\allbinary\logic\system\security\AbKeys::getInstance_0()->getKey_2($this->abeClientInformation, $file->getAbsolutePath_0()));
            $decrypted = $abCrypt->decrypt_1($outputStream->toByteArray_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(("Decrypted Template: \n" . \JR::str(\JR::newString($decrypted))), $this, 'setEncryptedTemplateFileAsInputStream(file)');
            }
            $this->setInputStream_1((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($decrypted));
            $this->setURIResolver_1((new \org\allbinary\data\tree\dom\BasicUriResolver())->jinit_BasicUriResolver_1(\org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->ENCRYPTED_EXTENSION));
        } catch (\Throwable $jxN73430) {
            $jcN73430 = \JR::caught($jxN73430);
            if (($jcN73430 instanceof \java\lang\Exception)) {
                $e = $jcN73430;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Failed to get Encrypted File: ');
                $stringBuffer->append_1($file->getPath_0());
                $stringBuffer->append_1(" \nName:");
                $stringBuffer->append_1($file->getName_0());
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, 'setEncryptedTemplateFileAsInputStream()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73430;
            }
        } finally {
            $this->streamUtil->close_1($outputStream);
            $this->streamUtil->close_1($inputStream);
        }
    }
    public function setEncryptedTemplateAsInputStream_0() {
        $outputStream = null;
        $inputStream = null;
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $inputStream = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1(\JS::getBytes_0($this->getTransformInfoInterface_0()->getTemplate_0()));
            $outputStream = $this->streamUtil->get_3($inputStream, $outputStream, \JR::newArray(16384, 0));
            $abCrypt = (new \org\allbinary\logic\control\crypt\jcehelper\AbCrypt())->jinit_AbCrypt_2(\org\allbinary\logic\control\crypt\jcehelper\KeySpecFactory::$DESEDE, \org\allbinary\logic\system\security\AbKeys::getInstance_0()->getKey_2($this->abeClientInformation, $this->getTransformInfoInterface_0()->getName_0()));
            $decrypted = $abCrypt->decrypt_1($outputStream->toByteArray_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(("Decrypted Template: \n" . \JR::s(\JA::toString_0($decrypted))), $this, 'setEncryptedTemplateAsInputStream()');
            }
            $this->setInputStream_1((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($decrypted));
            $this->setURIResolver_1((new \org\allbinary\data\tree\dom\BasicUriResolver())->jinit_BasicUriResolver_1(\org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->ENCRYPTED_EXTENSION));
        } catch (\Throwable $jxN74574) {
            $jcN74574 = \JR::caught($jxN74574);
            if (($jcN74574 instanceof \java\lang\Exception)) {
                $e = $jcN74574;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4(('Failed to set with template: ' . \JR::str($this->getTransformInfoInterface_0()->getTemplateFilePath_0())), $this, 'setEncryptedTemplateFileAsInputStream()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN74574;
            }
        } finally {
            $this->streamUtil->close_1($outputStream);
            $this->streamUtil->close_1($inputStream);
        }
    }
    public function setTemplateAsInputStream_0() {
        $inputStream = null;
        $outputStream = null;
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3($this->getTransformInfoInterface_0()->log_0(), $this, 'setTemplateAsInputStream()');
            }
            $transformInfoTemplateData = \org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0();
            $pathUtil = \org\allbinary\logic\io\path\PathUtil::getInstance_0();
            if (($this->getTransformInfoInterface_0()->getTemplateFilePath_0() !== null)) {
                $extension = $pathUtil->getExtensionWithAbPath_1($this->getTransformInfoInterface_0()->getTemplateFilePath_0());
                $filePath = $pathUtil->getWithoutExtensionWithAbPath_1($this->getTransformInfoInterface_0()->getTemplateFilePath_0());
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                    $this->logUtil->putF_3($this->getTransformInfoInterface_0()->log_0(), $this, 'setTemplateAsInputStream()');
                }
                if ((\JS::compareTo_1($extension, $transformInfoTemplateData->UNCRYPTED_EXTENSION) == 0)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1($filePath);
                    $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
                    $stringBuffer->append_1($transformInfoTemplateData->ENCRYPTED_EXTENSION);
                    $encFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($stringBuffer->toString_0());
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                        $this->logUtil->putF_3($this->getTransformInfoInterface_0()->log_0(), $this, 'setTemplateAsInputStream()');
                    }
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('Encrypted Template File isFile=');
                        $stringBuffer->appendboolean_1($encFile->isFile_0());
                        $stringBuffer->append_1("\nEncTemplateFilePath: ");
                        $stringBuffer->append_1($encFile->getPath_0());
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'setTemplateAsInputStream()');
                    }
                    if ($encFile->isFile_0()) {
                        $this->setEncryptedTemplateFileAsInputStream_1($encFile);
                        return;
                    } else {
                        $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($this->getTransformInfoInterface_0()->getTemplateFilePath_0());
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                            $this->logUtil->putF_3($this->getTransformInfoInterface_0()->log_0(), $this, 'setTemplateAsInputStream()');
                        }
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                            $this->logUtil->putF_3(('Template File isFile=' . \JR::bstr($file->isFile_0())), $this, 'setTemplateAsInputStream()');
                        }
                        if ($file->isFile_0()) {
                            $inputStream = \org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($file);
                            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
                            $outputStream = $this->streamUtil->get_3($inputStream, $outputStream, \JR::newArray(16384, 0));
                            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                                $this->logUtil->putF_3(('Template: ' . \JR::s($outputStream->toString_0())), $this, 'getTemplateAsInputStream()');
                            }
                            $this->setInputStream_1((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($outputStream->toByteArray_0()));
                            $this->setURIResolver_1((new \org\allbinary\data\tree\dom\BasicUriResolver())->jinit_BasicUriResolver_1($transformInfoTemplateData->UNCRYPTED_EXTENSION));
                            return;
                        }
                    }
                } else if ((\JS::compareTo_1($extension, $transformInfoTemplateData->ENCRYPTED_EXTENSION) == 0)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1($filePath);
                    $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
                    $stringBuffer->append_1($transformInfoTemplateData->ENCRYPTED_EXTENSION);
                    $file = \org\allbinary\logic\io\file\AbFile::createAbFile_1($stringBuffer->toString_0());
                    if ($file->isFile_0()) {
                        $this->setEncryptedTemplateFileAsInputStream_1($file);
                    }
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('View Template File Type Is Not Recognized: ' . \JR::str($this->getTransformInfoInterface_0()->getTemplateFilePath_0()))));
                }
            } else {
                $this->setEncryptedTemplateAsInputStream_0();
            }
        } catch (\Throwable $jxN75539) {
            $jcN75539 = \JR::caught($jxN75539);
            if (($jcN75539 instanceof \java\lang\Exception)) {
                $e = $jcN75539;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4('Failed to get Template Data', $this, 'setTemplateAsInputStream()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN75539;
            }
        } finally {
            $this->streamUtil->close_1($outputStream);
            $this->streamUtil->close_1($inputStream);
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Error setTemplateAsInputStream()'));
    }
}

\org\allbinary\logic\visual\transform\BasicTransformer::jclinit();

