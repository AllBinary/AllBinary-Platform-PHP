<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable;

class AlwaysRepaintBehavior extends \org\allbinary\game\displayable\RepaintBehavior {
    public $NAME = null;
    public static $jci_AlwaysRepaintBehavior = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_AlwaysRepaintBehavior) {
            return;
        }
        self::$jci_AlwaysRepaintBehavior = true;
        self::$instanceC = (new \org\allbinary\game\displayable\AlwaysRepaintBehavior())->jinit_AlwaysRepaintBehavior_0();
    }

    public function initFields_AlwaysRepaintBehavior() {
        $this->NAME = 'AlwaysRepaintBehavior';
        return $this;
    }

    public function jinit_AlwaysRepaintBehavior_0() {
        $this->jinit_RepaintBehavior_0();
        $this->initFields_AlwaysRepaintBehavior();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function repaint_1($canvas) {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        if ($features->isFeature_1($openGLFeatureFactory->OPENGL)) {
            \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->process_0();
        } else {
            $thread = (new \java\lang\Thread())->jinit_Thread_2((new \org\allbinary\game\displayable\RepaintRunnable())->jinit_RepaintRunnable_1($canvas), $this->NAME);
            $thread->start_0();
        }
    }
    public function onChangeRepaint_1($canvas) {
    }
}

\org\allbinary\game\displayable\AlwaysRepaintBehavior::jclinit();

