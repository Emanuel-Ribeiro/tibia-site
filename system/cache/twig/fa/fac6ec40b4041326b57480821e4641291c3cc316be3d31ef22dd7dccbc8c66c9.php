<?php

/* buttons.back.html.twig */
class __TwigTemplate_be724558255121786aad0df96466952497b3a3bbdfba1f222b139eba7ecb955f extends Twig_Template
{
    public function __construct(Twig_Environment $env)
    {
        parent::__construct($env);

        $this->parent = false;

        $this->blocks = array(
        );
    }

    protected function doDisplay(array $context, array $blocks = array())
    {
        // line 1
        $context["button_name"] = "Back";
        // line 2
        $context["button_image"] = "_sbutton_back";
        // line 3
        $this->loadTemplate("buttons.base.html.twig", "buttons.back.html.twig", 3)->display($context);
    }

    public function getTemplateName()
    {
        return "buttons.back.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  23 => 3,  21 => 2,  19 => 1,);
    }

    /** @deprecated since 1.27 (to be removed in 2.0). Use getSourceContext() instead */
    public function getSource()
    {
        @trigger_error('The '.__METHOD__.' method is deprecated since version 1.27 and will be removed in 2.0. Use getSourceContext() instead.', E_USER_DEPRECATED);

        return $this->getSourceContext()->getCode();
    }

    public function getSourceContext()
    {
        return new Twig_Source("", "buttons.back.html.twig", "C:\\Users\\Casa\\Desktop\\Tibia\\Xampp\\htdocs\\templates\\tibiacom\\buttons.back.html.twig");
    }
}
