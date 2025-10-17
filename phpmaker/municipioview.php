<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "municipioinfo.php" ?>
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
$municipio_view = new cmunicipio_view();
$Page =& $municipio_view;

// Page init
$municipio_view->Page_Init();

// Page main
$municipio_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($municipio->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var municipio_view = new ew_Page("municipio_view");

// page properties
municipio_view.PageID = "view"; // page ID
municipio_view.FormID = "fmunicipioview"; // form ID
var EW_PAGE_ID = municipio_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
municipio_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
municipio_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
municipio_view.ValidateRequired = false; // no JavaScript validation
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
<?php } ?>
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $municipio->TableCaption() ?>
<?php if ($municipio->Export == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $municipio_view->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $municipio_view->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $municipio_view->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $municipio_view->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
<br><br>
<?php if ($municipio->Export == "") { ?>
<a href="<?php echo $municipio_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $municipio_view->AddUrl ?>"><?php echo $Language->Phrase("ViewPageAddLink") ?></a>&nbsp;
<a href="<?php echo $municipio_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<a href="<?php echo $municipio_view->DeleteUrl ?>"><?php echo $Language->Phrase("ViewPageDeleteLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$municipio_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($municipio->mun_dep_cod->Visible) { // mun_dep_cod ?>
	<tr<?php echo $municipio->mun_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_dep_cod->FldCaption() ?></td>
		<td<?php echo $municipio->mun_dep_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_dep_cod->ViewAttributes() ?>><?php echo $municipio->mun_dep_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_prv_cod->Visible) { // mun_prv_cod ?>
	<tr<?php echo $municipio->mun_prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_prv_cod->FldCaption() ?></td>
		<td<?php echo $municipio->mun_prv_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_prv_cod->ViewAttributes() ?>><?php echo $municipio->mun_prv_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_cod->Visible) { // mun_cod ?>
	<tr<?php echo $municipio->mun_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_cod->FldCaption() ?></td>
		<td<?php echo $municipio->mun_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_cod->ViewAttributes() ?>><?php echo $municipio->mun_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_nom->Visible) { // mun_nom ?>
	<tr<?php echo $municipio->mun_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_nom->FldCaption() ?></td>
		<td<?php echo $municipio->mun_nom->CellAttributes() ?>>
<div<?php echo $municipio->mun_nom->ViewAttributes() ?>><?php echo $municipio->mun_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_pob->Visible) { // mun_pob ?>
	<tr<?php echo $municipio->mun_pob->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_pob->FldCaption() ?></td>
		<td<?php echo $municipio->mun_pob->CellAttributes() ?>>
<div<?php echo $municipio->mun_pob->ViewAttributes() ?>><?php echo $municipio->mun_pob->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_hom->Visible) { // mun_hom ?>
	<tr<?php echo $municipio->mun_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_hom->FldCaption() ?></td>
		<td<?php echo $municipio->mun_hom->CellAttributes() ?>>
<div<?php echo $municipio->mun_hom->ViewAttributes() ?>><?php echo $municipio->mun_hom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_muj->Visible) { // mun_muj ?>
	<tr<?php echo $municipio->mun_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_muj->FldCaption() ?></td>
		<td<?php echo $municipio->mun_muj->CellAttributes() ?>>
<div<?php echo $municipio->mun_muj->ViewAttributes() ?>><?php echo $municipio->mun_muj->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($municipio->mun_viv->Visible) { // mun_viv ?>
	<tr<?php echo $municipio->mun_viv->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $municipio->mun_viv->FldCaption() ?></td>
		<td<?php echo $municipio->mun_viv->CellAttributes() ?>>
<div<?php echo $municipio->mun_viv->ViewAttributes() ?>><?php echo $municipio->mun_viv->ViewValue ?></div></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($municipio->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$municipio_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cmunicipio_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'municipio';

	// Page object name
	var $PageObjName = 'municipio_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $municipio;
		if ($municipio->UseTokenInUrl) $PageUrl .= "t=" . $municipio->TableVar . "&"; // Add page token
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
		global $objForm, $municipio;
		if ($municipio->UseTokenInUrl) {
			if ($objForm)
				return ($municipio->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($municipio->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cmunicipio_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (municipio)
		$GLOBALS["municipio"] = new cmunicipio();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'municipio', TRUE);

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
		global $municipio;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$municipio->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$municipio->Export = $_POST["exporttype"];
		} else {
			$municipio->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $municipio->Export; // Get export parameter, used in header
		$gsExportFile = $municipio->TableVar; // Get export file, used in header
		if (@$_GET["mun_dep_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["mun_dep_cod"]);
		}
		if (@$_GET["mun_prv_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["mun_prv_cod"]);
		}
		if (@$_GET["mun_cod"] <> "") {
			if ($gsExportFile <> "") $gsExportFile .= "_";
			$gsExportFile .= ew_StripSlashes($_GET["mun_cod"]);
		}
		if ($municipio->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($municipio->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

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
	var $lDisplayRecs = 1;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $lRecCnt;
	var $arRecKey = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $municipio;

		// Load current record
		$bLoadCurrentRecord = FALSE;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["mun_dep_cod"] <> "") {
				$municipio->mun_dep_cod->setQueryStringValue($_GET["mun_dep_cod"]);
				$this->arRecKey["mun_dep_cod"] = $municipio->mun_dep_cod->QueryStringValue;
			} else {
				$sReturnUrl = "municipiolist.php"; // Return to list
			}
			if (@$_GET["mun_prv_cod"] <> "") {
				$municipio->mun_prv_cod->setQueryStringValue($_GET["mun_prv_cod"]);
				$this->arRecKey["mun_prv_cod"] = $municipio->mun_prv_cod->QueryStringValue;
			} else {
				$sReturnUrl = "municipiolist.php"; // Return to list
			}
			if (@$_GET["mun_cod"] <> "") {
				$municipio->mun_cod->setQueryStringValue($_GET["mun_cod"]);
				$this->arRecKey["mun_cod"] = $municipio->mun_cod->QueryStringValue;
			} else {
				$sReturnUrl = "municipiolist.php"; // Return to list
			}

			// Get action
			$municipio->CurrentAction = "I"; // Display form
			switch ($municipio->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "municipiolist.php"; // No matching record, return to list
					}
			}

			// Export data only
			if (in_array($municipio->Export, array("html","word","excel","xml","csv","email"))) {
				if ($municipio->Export == "email" && $municipio->ExportReturnUrl() == ew_CurrentPage()) // Default return page
					$municipio->setExportReturnUrl($municipio->ViewUrl()); // Add key
				$this->ExportData();
				if ($municipio->Export <> "email")
					$this->Page_Terminate(); // Terminate response
				exit();
			}
		} else {
			$sReturnUrl = "municipiolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$municipio->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $municipio;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$municipio->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$municipio->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $municipio->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$municipio->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$municipio->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$municipio->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $municipio;

		// Call Recordset Selecting event
		$municipio->Recordset_Selecting($municipio->CurrentFilter);

		// Load List page SQL
		$sSql = $municipio->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$municipio->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $municipio;
		$sFilter = $municipio->KeyFilter();

		// Call Row Selecting event
		$municipio->Row_Selecting($sFilter);

		// Load SQL based on filter
		$municipio->CurrentFilter = $sFilter;
		$sSql = $municipio->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$municipio->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $municipio;
		$municipio->mun_dep_cod->setDbValue($rs->fields('mun_dep_cod'));
		$municipio->mun_prv_cod->setDbValue($rs->fields('mun_prv_cod'));
		$municipio->mun_cod->setDbValue($rs->fields('mun_cod'));
		$municipio->mun_nom->setDbValue($rs->fields('mun_nom'));
		$municipio->mun_pob->setDbValue($rs->fields('mun_pob'));
		$municipio->mun_hom->setDbValue($rs->fields('mun_hom'));
		$municipio->mun_muj->setDbValue($rs->fields('mun_muj'));
		$municipio->mun_viv->setDbValue($rs->fields('mun_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $municipio;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "mun_dep_cod=" . urlencode($municipio->mun_dep_cod->CurrentValue) . "&mun_prv_cod=" . urlencode($municipio->mun_prv_cod->CurrentValue) . "&mun_cod=" . urlencode($municipio->mun_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "mun_dep_cod=" . urlencode($municipio->mun_dep_cod->CurrentValue) . "&mun_prv_cod=" . urlencode($municipio->mun_prv_cod->CurrentValue) . "&mun_cod=" . urlencode($municipio->mun_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "mun_dep_cod=" . urlencode($municipio->mun_dep_cod->CurrentValue) . "&mun_prv_cod=" . urlencode($municipio->mun_prv_cod->CurrentValue) . "&mun_cod=" . urlencode($municipio->mun_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "mun_dep_cod=" . urlencode($municipio->mun_dep_cod->CurrentValue) . "&mun_prv_cod=" . urlencode($municipio->mun_prv_cod->CurrentValue) . "&mun_cod=" . urlencode($municipio->mun_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "mun_dep_cod=" . urlencode($municipio->mun_dep_cod->CurrentValue) . "&mun_prv_cod=" . urlencode($municipio->mun_prv_cod->CurrentValue) . "&mun_cod=" . urlencode($municipio->mun_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "mun_dep_cod=" . urlencode($municipio->mun_dep_cod->CurrentValue) . "&mun_prv_cod=" . urlencode($municipio->mun_prv_cod->CurrentValue) . "&mun_cod=" . urlencode($municipio->mun_cod->CurrentValue);
		$this->AddUrl = $municipio->AddUrl();
		$this->EditUrl = $municipio->EditUrl();
		$this->CopyUrl = $municipio->CopyUrl();
		$this->DeleteUrl = $municipio->DeleteUrl();
		$this->ListUrl = $municipio->ListUrl();

		// Call Row_Rendering event
		$municipio->Row_Rendering();

		// Common render codes for all row types
		// mun_dep_cod

		$municipio->mun_dep_cod->CellCssStyle = ""; $municipio->mun_dep_cod->CellCssClass = "";
		$municipio->mun_dep_cod->CellAttrs = array(); $municipio->mun_dep_cod->ViewAttrs = array(); $municipio->mun_dep_cod->EditAttrs = array();

		// mun_prv_cod
		$municipio->mun_prv_cod->CellCssStyle = ""; $municipio->mun_prv_cod->CellCssClass = "";
		$municipio->mun_prv_cod->CellAttrs = array(); $municipio->mun_prv_cod->ViewAttrs = array(); $municipio->mun_prv_cod->EditAttrs = array();

		// mun_cod
		$municipio->mun_cod->CellCssStyle = ""; $municipio->mun_cod->CellCssClass = "";
		$municipio->mun_cod->CellAttrs = array(); $municipio->mun_cod->ViewAttrs = array(); $municipio->mun_cod->EditAttrs = array();

		// mun_nom
		$municipio->mun_nom->CellCssStyle = ""; $municipio->mun_nom->CellCssClass = "";
		$municipio->mun_nom->CellAttrs = array(); $municipio->mun_nom->ViewAttrs = array(); $municipio->mun_nom->EditAttrs = array();

		// mun_pob
		$municipio->mun_pob->CellCssStyle = ""; $municipio->mun_pob->CellCssClass = "";
		$municipio->mun_pob->CellAttrs = array(); $municipio->mun_pob->ViewAttrs = array(); $municipio->mun_pob->EditAttrs = array();

		// mun_hom
		$municipio->mun_hom->CellCssStyle = ""; $municipio->mun_hom->CellCssClass = "";
		$municipio->mun_hom->CellAttrs = array(); $municipio->mun_hom->ViewAttrs = array(); $municipio->mun_hom->EditAttrs = array();

		// mun_muj
		$municipio->mun_muj->CellCssStyle = ""; $municipio->mun_muj->CellCssClass = "";
		$municipio->mun_muj->CellAttrs = array(); $municipio->mun_muj->ViewAttrs = array(); $municipio->mun_muj->EditAttrs = array();

		// mun_viv
		$municipio->mun_viv->CellCssStyle = ""; $municipio->mun_viv->CellCssClass = "";
		$municipio->mun_viv->CellAttrs = array(); $municipio->mun_viv->ViewAttrs = array(); $municipio->mun_viv->EditAttrs = array();
		if ($municipio->RowType == EW_ROWTYPE_VIEW) { // View row

			// mun_dep_cod
			if (strval($municipio->mun_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($municipio->mun_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$municipio->mun_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$municipio->mun_dep_cod->ViewValue = $municipio->mun_dep_cod->CurrentValue;
				}
			} else {
				$municipio->mun_dep_cod->ViewValue = NULL;
			}
			$municipio->mun_dep_cod->CssStyle = "";
			$municipio->mun_dep_cod->CssClass = "";
			$municipio->mun_dep_cod->ViewCustomAttributes = "";

			// mun_prv_cod
			if (strval($municipio->mun_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($municipio->mun_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$municipio->mun_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$municipio->mun_prv_cod->ViewValue = $municipio->mun_prv_cod->CurrentValue;
				}
			} else {
				$municipio->mun_prv_cod->ViewValue = NULL;
			}
			$municipio->mun_prv_cod->CssStyle = "";
			$municipio->mun_prv_cod->CssClass = "";
			$municipio->mun_prv_cod->ViewCustomAttributes = "";

			// mun_cod
			$municipio->mun_cod->ViewValue = $municipio->mun_cod->CurrentValue;
			$municipio->mun_cod->CssStyle = "";
			$municipio->mun_cod->CssClass = "";
			$municipio->mun_cod->ViewCustomAttributes = "";

			// mun_nom
			$municipio->mun_nom->ViewValue = $municipio->mun_nom->CurrentValue;
			$municipio->mun_nom->CssStyle = "";
			$municipio->mun_nom->CssClass = "";
			$municipio->mun_nom->ViewCustomAttributes = "";

			// mun_pob
			$municipio->mun_pob->ViewValue = $municipio->mun_pob->CurrentValue;
			$municipio->mun_pob->CssStyle = "";
			$municipio->mun_pob->CssClass = "";
			$municipio->mun_pob->ViewCustomAttributes = "";

			// mun_hom
			$municipio->mun_hom->ViewValue = $municipio->mun_hom->CurrentValue;
			$municipio->mun_hom->CssStyle = "";
			$municipio->mun_hom->CssClass = "";
			$municipio->mun_hom->ViewCustomAttributes = "";

			// mun_muj
			$municipio->mun_muj->ViewValue = $municipio->mun_muj->CurrentValue;
			$municipio->mun_muj->CssStyle = "";
			$municipio->mun_muj->CssClass = "";
			$municipio->mun_muj->ViewCustomAttributes = "";

			// mun_viv
			$municipio->mun_viv->ViewValue = $municipio->mun_viv->CurrentValue;
			$municipio->mun_viv->CssStyle = "";
			$municipio->mun_viv->CssClass = "";
			$municipio->mun_viv->ViewCustomAttributes = "";

			// mun_dep_cod
			$municipio->mun_dep_cod->HrefValue = "";
			$municipio->mun_dep_cod->TooltipValue = "";

			// mun_prv_cod
			$municipio->mun_prv_cod->HrefValue = "";
			$municipio->mun_prv_cod->TooltipValue = "";

			// mun_cod
			$municipio->mun_cod->HrefValue = "";
			$municipio->mun_cod->TooltipValue = "";

			// mun_nom
			$municipio->mun_nom->HrefValue = "";
			$municipio->mun_nom->TooltipValue = "";

			// mun_pob
			$municipio->mun_pob->HrefValue = "";
			$municipio->mun_pob->TooltipValue = "";

			// mun_hom
			$municipio->mun_hom->HrefValue = "";
			$municipio->mun_hom->TooltipValue = "";

			// mun_muj
			$municipio->mun_muj->HrefValue = "";
			$municipio->mun_muj->TooltipValue = "";

			// mun_viv
			$municipio->mun_viv->HrefValue = "";
			$municipio->mun_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($municipio->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$municipio->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $municipio;
		$utf8 = FALSE;
		$bSelectLimit = FALSE;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $municipio->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;
		$this->SetUpStartRec(); // Set up start record position

		// Set the last record to display
		if ($this->lDisplayRecs < 0) {
			$this->lStopRec = $this->lTotalRecs;
		} else {
			$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
		}
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($municipio->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($municipio, "v");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($municipio->mun_dep_cod);
				$ExportDoc->ExportCaption($municipio->mun_prv_cod);
				$ExportDoc->ExportCaption($municipio->mun_cod);
				$ExportDoc->ExportCaption($municipio->mun_nom);
				$ExportDoc->ExportCaption($municipio->mun_pob);
				$ExportDoc->ExportCaption($municipio->mun_hom);
				$ExportDoc->ExportCaption($municipio->mun_muj);
				$ExportDoc->ExportCaption($municipio->mun_viv);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$municipio->CssClass = "";
				$municipio->CssStyle = "";
				$municipio->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($municipio->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('mun_dep_cod', $municipio->mun_dep_cod->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_prv_cod', $municipio->mun_prv_cod->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_cod', $municipio->mun_cod->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_nom', $municipio->mun_nom->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_pob', $municipio->mun_pob->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_hom', $municipio->mun_hom->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_muj', $municipio->mun_muj->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_viv', $municipio->mun_viv->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($municipio->mun_dep_cod);
					$ExportDoc->ExportField($municipio->mun_prv_cod);
					$ExportDoc->ExportField($municipio->mun_cod);
					$ExportDoc->ExportField($municipio->mun_nom);
					$ExportDoc->ExportField($municipio->mun_pob);
					$ExportDoc->ExportField($municipio->mun_hom);
					$ExportDoc->ExportField($municipio->mun_muj);
					$ExportDoc->ExportField($municipio->mun_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($municipio->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($municipio->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($municipio->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($municipio->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($municipio->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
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
}
?>
