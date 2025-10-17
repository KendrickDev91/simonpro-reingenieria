<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proceso_etapainfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$proceso_etapa_edit = new cproceso_etapa_edit();
$Page =& $proceso_etapa_edit;

// Page init
$proceso_etapa_edit->Page_Init();

// Page main
$proceso_etapa_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var proceso_etapa_edit = new ew_Page("proceso_etapa_edit");

// page properties
proceso_etapa_edit.PageID = "edit"; // page ID
proceso_etapa_edit.FormID = "fproceso_etapaedit"; // form ID
var EW_PAGE_ID = proceso_etapa_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
proceso_etapa_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_pet_prt_cod"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($proceso_etapa->pet_prt_cod->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_pet_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($proceso_etapa->pet_nom->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_pet_ndd"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($proceso_etapa->pet_ndd->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_pet_ord"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($proceso_etapa->pet_ord->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
proceso_etapa_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proceso_etapa_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proceso_etapa_edit.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proceso_etapa->TableCaption() ?><br><br>
<a href="<?php echo $proceso_etapa->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proceso_etapa_edit->ShowMessage();
?>
<form name="fproceso_etapaedit" id="fproceso_etapaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return proceso_etapa_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="proceso_etapa">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($proceso_etapa->pet_cod->Visible) { // pet_cod ?>
	<tr<?php echo $proceso_etapa->pet_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_cod->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_cod->CellAttributes() ?>><span id="el_pet_cod">
<div<?php echo $proceso_etapa->pet_cod->ViewAttributes() ?>><?php echo $proceso_etapa->pet_cod->EditValue ?></div><input type="hidden" name="x_pet_cod" id="x_pet_cod" value="<?php echo ew_HtmlEncode($proceso_etapa->pet_cod->CurrentValue) ?>">
</span><?php echo $proceso_etapa->pet_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_prt_cod->Visible) { // pet_prt_cod ?>
	<tr<?php echo $proceso_etapa->pet_prt_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_prt_cod->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $proceso_etapa->pet_prt_cod->CellAttributes() ?>><span id="el_pet_prt_cod">
<select id="x_pet_prt_cod" name="x_pet_prt_cod" title="<?php echo $proceso_etapa->pet_prt_cod->FldTitle() ?>"<?php echo $proceso_etapa->pet_prt_cod->EditAttributes() ?>>
<?php
if (is_array($proceso_etapa->pet_prt_cod->EditValue)) {
	$arwrk = $proceso_etapa->pet_prt_cod->EditValue;
	$rowswrk = count($arwrk);
	$emptywrk = TRUE;
	for ($rowcntwrk = 0; $rowcntwrk < $rowswrk; $rowcntwrk++) {
		$selwrk = (strval($proceso_etapa->pet_prt_cod->CurrentValue) == strval($arwrk[$rowcntwrk][0])) ? " selected=\"selected\"" : "";
		if ($selwrk <> "") $emptywrk = FALSE;
?>
<option value="<?php echo ew_HtmlEncode($arwrk[$rowcntwrk][0]) ?>"<?php echo $selwrk ?>>
<?php echo $arwrk[$rowcntwrk][1] ?>
</option>
<?php
	}
}
?>
</select>
</span><?php echo $proceso_etapa->pet_prt_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_nom->Visible) { // pet_nom ?>
	<tr<?php echo $proceso_etapa->pet_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $proceso_etapa->pet_nom->CellAttributes() ?>><span id="el_pet_nom">
<input type="text" name="x_pet_nom" id="x_pet_nom" title="<?php echo $proceso_etapa->pet_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $proceso_etapa->pet_nom->EditValue ?>"<?php echo $proceso_etapa->pet_nom->EditAttributes() ?>>
</span><?php echo $proceso_etapa->pet_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_ndd->Visible) { // pet_ndd ?>
	<tr<?php echo $proceso_etapa->pet_ndd->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_ndd->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_ndd->CellAttributes() ?>><span id="el_pet_ndd">
<input type="text" name="x_pet_ndd" id="x_pet_ndd" title="<?php echo $proceso_etapa->pet_ndd->FldTitle() ?>" size="30" value="<?php echo $proceso_etapa->pet_ndd->EditValue ?>"<?php echo $proceso_etapa->pet_ndd->EditAttributes() ?>>
</span><?php echo $proceso_etapa->pet_ndd->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_obs->Visible) { // pet_obs ?>
	<tr<?php echo $proceso_etapa->pet_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_obs->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_obs->CellAttributes() ?>><span id="el_pet_obs">
<textarea name="x_pet_obs" id="x_pet_obs" title="<?php echo $proceso_etapa->pet_obs->FldTitle() ?>" cols="35" rows="4"<?php echo $proceso_etapa->pet_obs->EditAttributes() ?>><?php echo $proceso_etapa->pet_obs->EditValue ?></textarea>
</span><?php echo $proceso_etapa->pet_obs->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proceso_etapa->pet_ord->Visible) { // pet_ord ?>
	<tr<?php echo $proceso_etapa->pet_ord->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_etapa->pet_ord->FldCaption() ?></td>
		<td<?php echo $proceso_etapa->pet_ord->CellAttributes() ?>><span id="el_pet_ord">
<input type="text" name="x_pet_ord" id="x_pet_ord" title="<?php echo $proceso_etapa->pet_ord->FldTitle() ?>" size="30" value="<?php echo $proceso_etapa->pet_ord->EditValue ?>"<?php echo $proceso_etapa->pet_ord->EditAttributes() ?>>
</span><?php echo $proceso_etapa->pet_ord->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("EditBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$proceso_etapa_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cproceso_etapa_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'proceso_etapa';

	// Page object name
	var $PageObjName = 'proceso_etapa_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proceso_etapa;
		if ($proceso_etapa->UseTokenInUrl) $PageUrl .= "t=" . $proceso_etapa->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $proceso_etapa;
		if ($proceso_etapa->UseTokenInUrl) {
			if ($objForm)
				return ($proceso_etapa->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proceso_etapa->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproceso_etapa_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proceso_etapa)
		$GLOBALS["proceso_etapa"] = new cproceso_etapa();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proceso_etapa', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $proceso_etapa;

		// Create form object
		$objForm = new cFormObj();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $sDbMasterFilter;
	var $sDbDetailFilter;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $proceso_etapa;

		// Load key from QueryString
		if (@$_GET["pet_cod"] <> "")
			$proceso_etapa->pet_cod->setQueryStringValue($_GET["pet_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$proceso_etapa->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$proceso_etapa->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$proceso_etapa->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$proceso_etapa->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($proceso_etapa->pet_cod->CurrentValue == "")
			$this->Page_Terminate("proceso_etapalist.php"); // Invalid key, return to list
		switch ($proceso_etapa->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("proceso_etapalist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$proceso_etapa->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $proceso_etapa->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$proceso_etapa->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$proceso_etapa->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $proceso_etapa;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $proceso_etapa;
		$proceso_etapa->pet_cod->setFormValue($objForm->GetValue("x_pet_cod"));
		$proceso_etapa->pet_prt_cod->setFormValue($objForm->GetValue("x_pet_prt_cod"));
		$proceso_etapa->pet_nom->setFormValue($objForm->GetValue("x_pet_nom"));
		$proceso_etapa->pet_ndd->setFormValue($objForm->GetValue("x_pet_ndd"));
		$proceso_etapa->pet_obs->setFormValue($objForm->GetValue("x_pet_obs"));
		$proceso_etapa->pet_ord->setFormValue($objForm->GetValue("x_pet_ord"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $proceso_etapa;
		$this->LoadRow();
		$proceso_etapa->pet_cod->CurrentValue = $proceso_etapa->pet_cod->FormValue;
		$proceso_etapa->pet_prt_cod->CurrentValue = $proceso_etapa->pet_prt_cod->FormValue;
		$proceso_etapa->pet_nom->CurrentValue = $proceso_etapa->pet_nom->FormValue;
		$proceso_etapa->pet_ndd->CurrentValue = $proceso_etapa->pet_ndd->FormValue;
		$proceso_etapa->pet_obs->CurrentValue = $proceso_etapa->pet_obs->FormValue;
		$proceso_etapa->pet_ord->CurrentValue = $proceso_etapa->pet_ord->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proceso_etapa;
		$sFilter = $proceso_etapa->KeyFilter();

		// Call Row Selecting event
		$proceso_etapa->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proceso_etapa->CurrentFilter = $sFilter;
		$sSql = $proceso_etapa->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proceso_etapa->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proceso_etapa;
		$proceso_etapa->pet_cod->setDbValue($rs->fields('pet_cod'));
		$proceso_etapa->pet_prt_cod->setDbValue($rs->fields('pet_prt_cod'));
		$proceso_etapa->pet_nom->setDbValue($rs->fields('pet_nom'));
		$proceso_etapa->pet_ndd->setDbValue($rs->fields('pet_ndd'));
		$proceso_etapa->pet_obs->setDbValue($rs->fields('pet_obs'));
		$proceso_etapa->pet_ord->setDbValue($rs->fields('pet_ord'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proceso_etapa;

		// Initialize URLs
		// Call Row_Rendering event

		$proceso_etapa->Row_Rendering();

		// Common render codes for all row types
		// pet_cod

		$proceso_etapa->pet_cod->CellCssStyle = ""; $proceso_etapa->pet_cod->CellCssClass = "";
		$proceso_etapa->pet_cod->CellAttrs = array(); $proceso_etapa->pet_cod->ViewAttrs = array(); $proceso_etapa->pet_cod->EditAttrs = array();

		// pet_prt_cod
		$proceso_etapa->pet_prt_cod->CellCssStyle = ""; $proceso_etapa->pet_prt_cod->CellCssClass = "";
		$proceso_etapa->pet_prt_cod->CellAttrs = array(); $proceso_etapa->pet_prt_cod->ViewAttrs = array(); $proceso_etapa->pet_prt_cod->EditAttrs = array();

		// pet_nom
		$proceso_etapa->pet_nom->CellCssStyle = ""; $proceso_etapa->pet_nom->CellCssClass = "";
		$proceso_etapa->pet_nom->CellAttrs = array(); $proceso_etapa->pet_nom->ViewAttrs = array(); $proceso_etapa->pet_nom->EditAttrs = array();

		// pet_ndd
		$proceso_etapa->pet_ndd->CellCssStyle = ""; $proceso_etapa->pet_ndd->CellCssClass = "";
		$proceso_etapa->pet_ndd->CellAttrs = array(); $proceso_etapa->pet_ndd->ViewAttrs = array(); $proceso_etapa->pet_ndd->EditAttrs = array();

		// pet_obs
		$proceso_etapa->pet_obs->CellCssStyle = ""; $proceso_etapa->pet_obs->CellCssClass = "";
		$proceso_etapa->pet_obs->CellAttrs = array(); $proceso_etapa->pet_obs->ViewAttrs = array(); $proceso_etapa->pet_obs->EditAttrs = array();

		// pet_ord
		$proceso_etapa->pet_ord->CellCssStyle = ""; $proceso_etapa->pet_ord->CellCssClass = "";
		$proceso_etapa->pet_ord->CellAttrs = array(); $proceso_etapa->pet_ord->ViewAttrs = array(); $proceso_etapa->pet_ord->EditAttrs = array();
		if ($proceso_etapa->RowType == EW_ROWTYPE_VIEW) { // View row

			// pet_cod
			$proceso_etapa->pet_cod->ViewValue = $proceso_etapa->pet_cod->CurrentValue;
			$proceso_etapa->pet_cod->CssStyle = "";
			$proceso_etapa->pet_cod->CssClass = "";
			$proceso_etapa->pet_cod->ViewCustomAttributes = "";

			// pet_prt_cod
			if (strval($proceso_etapa->pet_prt_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prt_cod` = " . ew_AdjustSql($proceso_etapa->pet_prt_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `prt_nom` FROM `proceso_tipo`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$proceso_etapa->pet_prt_cod->ViewValue = $rswrk->fields('prt_nom');
					$rswrk->Close();
				} else {
					$proceso_etapa->pet_prt_cod->ViewValue = $proceso_etapa->pet_prt_cod->CurrentValue;
				}
			} else {
				$proceso_etapa->pet_prt_cod->ViewValue = NULL;
			}
			$proceso_etapa->pet_prt_cod->CssStyle = "";
			$proceso_etapa->pet_prt_cod->CssClass = "";
			$proceso_etapa->pet_prt_cod->ViewCustomAttributes = "";

			// pet_nom
			$proceso_etapa->pet_nom->ViewValue = $proceso_etapa->pet_nom->CurrentValue;
			$proceso_etapa->pet_nom->CssStyle = "";
			$proceso_etapa->pet_nom->CssClass = "";
			$proceso_etapa->pet_nom->ViewCustomAttributes = "";

			// pet_ndd
			$proceso_etapa->pet_ndd->ViewValue = $proceso_etapa->pet_ndd->CurrentValue;
			$proceso_etapa->pet_ndd->CssStyle = "";
			$proceso_etapa->pet_ndd->CssClass = "";
			$proceso_etapa->pet_ndd->ViewCustomAttributes = "";

			// pet_obs
			$proceso_etapa->pet_obs->ViewValue = $proceso_etapa->pet_obs->CurrentValue;
			$proceso_etapa->pet_obs->CssStyle = "";
			$proceso_etapa->pet_obs->CssClass = "";
			$proceso_etapa->pet_obs->ViewCustomAttributes = "";

			// pet_ord
			$proceso_etapa->pet_ord->ViewValue = $proceso_etapa->pet_ord->CurrentValue;
			$proceso_etapa->pet_ord->CssStyle = "";
			$proceso_etapa->pet_ord->CssClass = "";
			$proceso_etapa->pet_ord->ViewCustomAttributes = "";

			// pet_cod
			$proceso_etapa->pet_cod->HrefValue = "";
			$proceso_etapa->pet_cod->TooltipValue = "";

			// pet_prt_cod
			$proceso_etapa->pet_prt_cod->HrefValue = "";
			$proceso_etapa->pet_prt_cod->TooltipValue = "";

			// pet_nom
			$proceso_etapa->pet_nom->HrefValue = "";
			$proceso_etapa->pet_nom->TooltipValue = "";

			// pet_ndd
			$proceso_etapa->pet_ndd->HrefValue = "";
			$proceso_etapa->pet_ndd->TooltipValue = "";

			// pet_obs
			$proceso_etapa->pet_obs->HrefValue = "";
			$proceso_etapa->pet_obs->TooltipValue = "";

			// pet_ord
			$proceso_etapa->pet_ord->HrefValue = "";
			$proceso_etapa->pet_ord->TooltipValue = "";
		} elseif ($proceso_etapa->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// pet_cod
			$proceso_etapa->pet_cod->EditCustomAttributes = "";
			$proceso_etapa->pet_cod->EditValue = $proceso_etapa->pet_cod->CurrentValue;
			$proceso_etapa->pet_cod->CssStyle = "";
			$proceso_etapa->pet_cod->CssClass = "";
			$proceso_etapa->pet_cod->ViewCustomAttributes = "";

			// pet_prt_cod
			$proceso_etapa->pet_prt_cod->EditCustomAttributes = "";
				$sFilterWrk = "";
			$sSqlWrk = "SELECT `prt_cod`, `prt_nom`, '' AS Disp2Fld, '' AS SelectFilterFld FROM `proceso_tipo`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
			$rswrk = $conn->Execute($sSqlWrk);
			$arwrk = ($rswrk) ? $rswrk->GetRows() : array();
			if ($rswrk) $rswrk->Close();
			array_unshift($arwrk, array("", $Language->Phrase("PleaseSelect")));
			$proceso_etapa->pet_prt_cod->EditValue = $arwrk;

			// pet_nom
			$proceso_etapa->pet_nom->EditCustomAttributes = "";
			$proceso_etapa->pet_nom->EditValue = ew_HtmlEncode($proceso_etapa->pet_nom->CurrentValue);

			// pet_ndd
			$proceso_etapa->pet_ndd->EditCustomAttributes = "";
			$proceso_etapa->pet_ndd->EditValue = ew_HtmlEncode($proceso_etapa->pet_ndd->CurrentValue);

			// pet_obs
			$proceso_etapa->pet_obs->EditCustomAttributes = "";
			$proceso_etapa->pet_obs->EditValue = ew_HtmlEncode($proceso_etapa->pet_obs->CurrentValue);

			// pet_ord
			$proceso_etapa->pet_ord->EditCustomAttributes = "";
			$proceso_etapa->pet_ord->EditValue = ew_HtmlEncode($proceso_etapa->pet_ord->CurrentValue);

			// Edit refer script
			// pet_cod

			$proceso_etapa->pet_cod->HrefValue = "";

			// pet_prt_cod
			$proceso_etapa->pet_prt_cod->HrefValue = "";

			// pet_nom
			$proceso_etapa->pet_nom->HrefValue = "";

			// pet_ndd
			$proceso_etapa->pet_ndd->HrefValue = "";

			// pet_obs
			$proceso_etapa->pet_obs->HrefValue = "";

			// pet_ord
			$proceso_etapa->pet_ord->HrefValue = "";
		}

		// Call Row Rendered event
		if ($proceso_etapa->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proceso_etapa->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $proceso_etapa;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($proceso_etapa->pet_prt_cod->FormValue) && $proceso_etapa->pet_prt_cod->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $proceso_etapa->pet_prt_cod->FldCaption();
		}
		if (!is_null($proceso_etapa->pet_nom->FormValue) && $proceso_etapa->pet_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $proceso_etapa->pet_nom->FldCaption();
		}
		if (!ew_CheckInteger($proceso_etapa->pet_ndd->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $proceso_etapa->pet_ndd->FldErrMsg();
		}
		if (!ew_CheckInteger($proceso_etapa->pet_ord->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $proceso_etapa->pet_ord->FldErrMsg();
		}

		// Return validate result
		$ValidateForm = ($gsFormError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateForm = $ValidateForm && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $sFormCustomError;
		}
		return $ValidateForm;
	}

	// Update record based on key values
	function EditRow() {
		global $conn, $Security, $Language, $proceso_etapa;
		$sFilter = $proceso_etapa->KeyFilter();
		$proceso_etapa->CurrentFilter = $sFilter;
		$sSql = $proceso_etapa->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE)
			return FALSE;
		if ($rs->EOF) {
			$EditRow = FALSE; // Update Failed
		} else {

			// Save old values
			$rsold =& $rs->fields;
			$rsnew = array();

			// pet_prt_cod
			$proceso_etapa->pet_prt_cod->SetDbValueDef($rsnew, $proceso_etapa->pet_prt_cod->CurrentValue, 0, FALSE);

			// pet_nom
			$proceso_etapa->pet_nom->SetDbValueDef($rsnew, $proceso_etapa->pet_nom->CurrentValue, "", FALSE);

			// pet_ndd
			$proceso_etapa->pet_ndd->SetDbValueDef($rsnew, $proceso_etapa->pet_ndd->CurrentValue, NULL, FALSE);

			// pet_obs
			$proceso_etapa->pet_obs->SetDbValueDef($rsnew, $proceso_etapa->pet_obs->CurrentValue, NULL, FALSE);

			// pet_ord
			$proceso_etapa->pet_ord->SetDbValueDef($rsnew, $proceso_etapa->pet_ord->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $proceso_etapa->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($proceso_etapa->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($proceso_etapa->CancelMessage <> "") {
					$this->setMessage($proceso_etapa->CancelMessage);
					$proceso_etapa->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$proceso_etapa->Row_Updated($rsold, $rsnew);
		$rs->Close();
		return $EditRow;
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
