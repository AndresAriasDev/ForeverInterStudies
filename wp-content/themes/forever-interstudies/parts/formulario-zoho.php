<?php
/**
 * Formulario de asesoría: Web-to-Lead de Zoho CRM.
 * Los campos ocultos, los name/value y data-wf-* vienen de Zoho: no cambiarlos.
 * Los scripts de Zoho (data-zoho-*) los carga landing-temporal.js al acercarse al formulario.
 *
 * @package forever-interstudies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="crmWebToEntityForm" class="crmWebToEntityForm">
<form id="webform7527626000010027002" action="https://crm.zoho.com/crm/WebToLeadForm" name="WebToLeads7527626000010027002" method="POST" data-wf-submit="checkMandatory7527626000010027002" accept-charset="UTF-8" data-zoho-runtime="https://crm.zoho.com/crm/javascript/webform-runtime.js" data-zoho-analitica="https://crm.zohopublic.com/crm/WebFormAnalyticsServeServlet?rid=abdbad4a99dcad472484bf041833c4521b3bc7531a6b0783773e1dc813dd88ed3d5d3a1a61504b737de105b467037f02gid3c4b426b595c00bf59c0d54ba354c2878ae6fdfcff76c10f830b0778c95d0598gid02a6572e7f13988b38ebda2fedbcee0f05ede9b575f7a98f35a73b4190549f7dgidca0101bfd8650c96d3762bb3a3d7f3b5729be8d6f1fc15aec7f93902d55c0645&tw=f3ed71e4854547c43b47d7c0205b13585e03f6f1736cb518a53e03e96dc45734&version=v2" novalidate>
	<!-- Campos de Zoho: no quitar -->
	<input type="text" style="display:none;" name="xnQsjsdp" value="e5a7e1ff04f4642cb49676d881f73d33027bd2f1029edc9cf3fc5857fcb87c30">
	<input type="hidden" name="zc_gad" id="zc_gad" value="">
	<input type="text" style="display:none;" name="xmIwtLD" value="ef75ae8e04d71c181fc9f8e0c77513e499de6caf921b6e985fe39d077258bcc7e9c9a2c1168723746c39927cab3308e9">
	<input type="text" style="display:none;" name="actionType" value="TGVhZHM=">
	<input type="text" style="display:none;" name="returnURL" value="<?php echo esc_url( home_url( '/?asesoria=ok#formulario' ) ); ?>">
	<input type="text" style="display:none;" name="aG9uZXlwb3Q" value="">

	<div class="campo-fila">
		<p class="campo">
			<label for="First_Name">Nombre</label>
			<input type="text" id="First_Name" name="First Name" maxlength="40" placeholder="Tu nombre" autocomplete="given-name">
		</p>
		<p class="campo">
			<label for="Last_Name">Apellidos *</label>
			<input type="text" id="Last_Name" name="Last Name" maxlength="80" placeholder="Tus apellidos" autocomplete="family-name" aria-required="true">
			<span class="campo__error" id="Last_Name_error" role="alert"></span>
		</p>
	</div>

	<div class="campo-fila">
		<p class="campo">
			<label for="Mobile">Celular / WhatsApp</label>
			<input type="tel" id="Mobile" name="Mobile" maxlength="30" placeholder="099 XXX XXXX" autocomplete="tel">
		</p>
		<p class="campo">
			<label for="Email">Correo electrónico</label>
			<input type="email" ftype="email" id="Email" name="Email" maxlength="100" crmlabel="" placeholder="tucorreo@ejemplo.com" autocomplete="email">
			<span class="campo__error" id="Email_error" role="alert"></span>
		</p>
	</div>

	<p class="campo">
		<label for="LEADCF1">Programa de interés</label>
		<select id="LEADCF1" name="LEADCF1" role="combobox" aria-expanded="false" aria-haspopup="listbox" data-wf-change="addAriaSelected7527626000010027002">
			<option value="-None-">Elige un programa</option>
			<option value="Work and Travel">Work and Travel</option>
			<option value="Pasantias Pagadas">Pasantías Pagadas</option>
			<option value="Idiomas">Idiomas</option>
			<option value="Au Pair">Au Pair</option>
			<option value="Camp Counselor">Camp Counselor</option>
			<option value="Campamentos de Verano">Campamentos de Verano</option>
			<option value="Maestrías">Maestrías</option>
		</select>
	</p>

	<div class="campo-fila">
		<p class="campo">
			<label for="LEADCF3">Destino</label>
			<select id="LEADCF3" name="LEADCF3" role="combobox" aria-expanded="false" aria-haspopup="listbox" data-wf-change="addAriaSelected7527626000010027002">
				<option value="-None-">Selecciona</option>
				<option value="USA">Estados Unidos</option>
				<option value="Australia">Australia</option>
				<option value="España">España</option>
				<option value="Irlanda">Irlanda</option>
				<option value="Canada">Canadá</option>
				<option value="Alemania">Alemania</option>
				<option value="Emiratos Arabes">Emiratos Árabes</option>
				<option value="Malta">Malta</option>
			</select>
		</p>
		<p class="campo">
			<label for="LEADCF4">Temporada</label>
			<select id="LEADCF4" name="LEADCF4" role="combobox" aria-expanded="false" aria-haspopup="listbox" data-wf-change="addAriaSelected7527626000010027002">
				<option value="-None-">Selecciona</option>
				<option value="Spring">Primavera</option>
				<option value="Summer">Verano</option>
				<option value="Winter">Invierno</option>
				<option value="No Aplica">No aplica</option>
			</select>
		</p>
	</div>

	<p class="campo">
		<label for="LEADCF6">Universidad / Institución</label>
		<input type="text" id="LEADCF6" name="LEADCF6" maxlength="255" placeholder="¿Dónde estudias?">
	</p>

	<button type="submit" id="formsubmit" class="btn btn--ancho formsubmit">
		Solicita tu asesoría gratuita
		<span class="btn__icono" aria-hidden="true">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7Z"/></svg>
		</span>
	</button>

	<span id="wfConfig7527626000010027002" class="wfaWebformConfigAnchor" data-wf-config='{&#34;formId&#34;:&#34;7527626000010027002&#34;,&#34;actiononsubmit&#34;:2,&#34;msgs&#34;:{&#34;validEmail&#34;:&#34;Introduzca una dirección de correo electrónico válida.&#34;,&#34;cannotEmpty&#34;:&#34;no puede estar vacío.&#34;,&#34;fileUpload&#34;:&#34;Seleccione un archivo para cargar.&#34;,&#34;cannotNone&#34;:&#34;no puede ser nulo.&#34;},&#34;mndFields&#34;:[{&#34;name&#34;:&#34;Last Name&#34;,&#34;label&#34;:&#34;Apellidos&#34;}],&#34;isReCaptchaEnabled&#34;:false,&#34;isNumberFieldUsed&#34;:false,&#34;isCheckboxPresent&#34;:false,&#34;isPrivacyTool&#34;:false,&#34;isInvFieldUsed&#34;:true,&#34;isDateFieldUsed&#34;:false,&#34;type&#34;:0,&#34;bindCaptchaFocusListener&#34;:false,&#34;isCookieConsentFlowEnabled&#34;:true,&#34;isCaptcha&#34;:false,&#34;isfileUp&#34;:false,&#34;isWebformsActionEnabled&#34;:true,&#34;htmlFormName&#34;:&#34;WebToLeads7527626000010027002&#34;,&#34;picklistPresent&#34;:true,&#34;isZLiveDeskTracking&#34;:false}' data-ajax-replace-pending="true"></span>
</form>
</div>
