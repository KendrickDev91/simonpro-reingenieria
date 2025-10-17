<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "departamentoinfo.php" ?>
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
$departamento_delete = new cdepartamento_delete();
$Page =& $departamento_delete;

// Page init
$departamento_delete->Page_Init();

// Page main
$departamento_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var departamento_delete = new ew_Page("departamento_delete");

// page properties
departamento_delete.PageID = "delete"; // page ID
departamento_delete.FormID = "fdepartamentodelete"; // form ID
var EW_PAGE_ID = departamento_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
departamento_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
departamento_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
departamento_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $departamento_delete->LoadRecordset())
	$departamento_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($departamento_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$departamento_delete->Page_Terminate("departamentolist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $departamento->TableCaption() ?><br><br>
<a href="<?php echo $departamento->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$departamento_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="departamento">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($departamento_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $departamento->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $departamento->dep_pai_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $departamento->dep_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $departamento->dep_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $departamento->dep_abr->FldCaption() ?></td>
		<td valign="top"><?php echo $departamento->dep_pob->FldCaption() ?></td>
		<td valign="top"><?php echo $departamento->dep_hom->FldCaption() ?></td>
		<td valign="top"><?php echo $departamento->dep_muj->FldCaption() ?></td>
		<td valign="top"><?php echo $departamento->dep_viv->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$departamento_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$departamento_delete->lRecCnt++;

	// Set row properties
	$departamento->CssClass = "";
	$departamento->CssStyle = "";
	$departamento->RowAttrs = array();
	$departamento->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$departamento_delete->LoadRowValues($rs);

	// Render row
	$departamento_delete->RenderRow();
?>
	<tr<?php echo $departamento->RowAttributes() ?>>
		<td<?php echo $departamento->dep_pai_cod->CellAttributes() ?>>
<div<?php echo $departamento->dep_pai_cod->ViewAttributes() ?>><?php echo $departamento->dep_pai_cod->ListViewValue() ?></div></td>
		<td<?php echo $departamento->dep_cod->CellAttributes() ?>>
<div<?php echo $departamento->dep_cod->ViewAttributes() ?>><?php echo $departamento->dep_cod->ListViewValue() ?></div></td>
		<td<?php echo $departamento->dep_nom->CellAttributes() ?>>
<div<?php echo $departamento->dep_nom->ViewAttributes() ?>><?php echo $departamento->dep_nom->ListViewValue() ?></div></td>
		<td<?php echo $departamento->dep_abr->CellAttributes() ?>>
<div<?php echo $departamento->dep_abr->ViewAttributes() ?>><?php echo $departamento->dep_abr->ListViewValue() ?></div></td>
		<td<?php echo $departamento->dep_pob->CellAttributes() ?>>
<div<?php echo $departamento->dep_pob->ViewAttributes() ?>><?php echo $departamento->dep_pob->ListViewValue() ?></div></td>
		<td<?php echo $departamento->dep_hom->CellAttributes() ?>>
<div<?php echo $departamento->dep_hom->ViewAttributes() ?>><?php echo $departamento->dep_hom->ListViewValue() ?></div></td>
		<td<?php echo $departamento->dep_muj->CellAttributes() ?>>
<div<?php echo $departamento->dep_muj->ViewAttributes() ?>><?php echo $departamento->dep_muj->ListViewValue() ?></div></td>
		<td<?php echo $departamento->dep_viv->CellAttributes() ?>>
<div<?php echo $departamento->dep_viv->ViewAttributes() ?>><?php echo $departamento->dep_viv->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$departamento_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cdepartamento_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'departamento';

	// Page object name
	var $PageObjName = 'departamento_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $departamento;
		if ($departamento->UseTokenInUrl) $PageUrl .= "t=" . $departamento->TableVar . "&"; // Add page token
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
		global $objForm, $departamento;
		if ($departamento->UseTokenInUrl) {
			if ($objForm)
				return ($departamento->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($departamento->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cdepartamento_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (departamento)
		$GLOBALS["departamento"] = new cdepartamento();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'departamento', TRUE);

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
		global $departamento;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $departamento;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["dep_cod"] <> "") {
			$departamento->dep_cod->setQueryStringValue($_GET["dep_cod"]);
			if (!is_numeric($departamento->dep_cod->QueryStringValue))
				$this->Page_Terminate("departamentolist.php"); // Prevent SQL injection, exit
			$sKey .= $departamento->dep_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("departamentolist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("departamentolist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`dep_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in departamento class, departamentoinfo.php

		$departamento->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$departamento->CurrentAction = $_POST["a_delete"];
		} else {
			$departamento->CurrentAction = "I"; // Display record
		}
		switch ($departamento->CurrentAction) {
			case "D": // Delete
				$departamento->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($departamento->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $departamento;
		$DeleteRows = TRUE;
		$sWrkFilter = $departamento->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in departamento class, departamentoinfo.php

		$departamento->CurrentFilter = $sWrkFilter;
		$sSql = $departamento->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $departamento->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['dep_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($departamento->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($departamento->CancelMessage <> "") {
				$this->setMessage($departamento->CancelMessage);
				$departamento->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$departamento->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $departamento;

		// Call Recordset Selecting event
		$departamento->Recordset_Selecting($departamento->CurrentFilter);

		// Load List page SQL
		$sSql = $departamento->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$departamento->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $departamento;
		$sFilter = $departamento->KeyFilter();

		// Call Row Selecting event
		$departamento->Row_Selecting($sFilter);

		// Load SQL based on filter
		$departamento->CurrentFilter = $sFilter;
		$sSql = $departamento->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$departamento->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $departamento;
		$departamento->dep_pai_cod->setDbValue($rs->fields('dep_pai_cod'));
		$departamento->dep_cod->setDbValue($rs->fields('dep_cod'));
		$departamento->dep_nom->setDbValue($rs->fields('dep_nom'));
		$departamento->dep_abr->setDbValue($rs->fields('dep_abr'));
		$departamento->dep_pob->setDbValue($rs->fields('dep_pob'));
		$departamento->dep_hom->setDbValue($rs->fields('dep_hom'));
		$departamento->dep_muj->setDbValue($rs->fields('dep_muj'));
		$departamento->dep_viv->setDbValue($rs->fields('dep_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $departamento;

		// Initialize URLs
		// Call Row_Rendering event

		$departamento->Row_Rendering();

		// Common render codes for all row types
		// dep_pai_cod

		$departamento->dep_pai_cod->CellCssStyle = ""; $departamento->dep_pai_cod->CellCssClass = "";
		$departamento->dep_pai_cod->CellAttrs = array(); $departamento->dep_pai_cod->ViewAttrs = array(); $departamento->dep_pai_cod->EditAttrs = array();

		// dep_cod
		$departamento->dep_cod->CellCssStyle = ""; $departamento->dep_cod->CellCssClass = "";
		$departamento->dep_cod->CellAttrs = array(); $departamento->dep_cod->ViewAttrs = array(); $departamento->dep_cod->EditAttrs = array();

		// dep_nom
		$departamento->dep_nom->CellCssStyle = ""; $departamento->dep_nom->CellCssClass = "";
		$departamento->dep_nom->CellAttrs = array(); $departamento->dep_nom->ViewAttrs = array(); $departamento->dep_nom->EditAttrs = array();

		// dep_abr
		$departamento->dep_abr->CellCssStyle = ""; $departamento->dep_abr->CellCssClass = "";
		$departamento->dep_abr->CellAttrs = array(); $departamento->dep_abr->ViewAttrs = array(); $departamento->dep_abr->EditAttrs = array();

		// dep_pob
		$departamento->dep_pob->CellCssStyle = ""; $departamento->dep_pob->CellCssClass = "";
		$departamento->dep_pob->CellAttrs = array(); $departamento->dep_pob->ViewAttrs = array(); $departamento->dep_pob->EditAttrs = array();

		// dep_hom
		$departamento->dep_hom->CellCssStyle = ""; $departamento->dep_hom->CellCssClass = "";
		$departamento->dep_hom->CellAttrs = array(); $departamento->dep_hom->ViewAttrs = array(); $departamento->dep_hom->EditAttrs = array();

		// dep_muj
		$departamento->dep_muj->CellCssStyle = ""; $departamento->dep_muj->CellCssClass = "";
		$departamento->dep_muj->CellAttrs = array(); $departamento->dep_muj->ViewAttrs = array(); $departamento->dep_muj->EditAttrs = array();

		// dep_viv
		$departamento->dep_viv->CellCssStyle = ""; $departamento->dep_viv->CellCssClass = "";
		$departamento->dep_viv->CellAttrs = array(); $departamento->dep_viv->ViewAttrs = array(); $departamento->dep_viv->EditAttrs = array();
		if ($departamento->RowType == EW_ROWTYPE_VIEW) { // View row

			// dep_pai_cod
			if (strval($departamento->dep_pai_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pai_cod` = " . ew_AdjustSql($departamento->dep_pai_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pai_nom` FROM `pais`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$departamento->dep_pai_cod->ViewValue = $rswrk->fields('pai_nom');
					$rswrk->Close();
				} else {
					$departamento->dep_pai_cod->ViewValue = $departamento->dep_pai_cod->CurrentValue;
				}
			} else {
				$departamento->dep_pai_cod->ViewValue = NULL;
			}
			$departamento->dep_pai_cod->CssStyle = "";
			$departamento->dep_pai_cod->CssClass = "";
			$departamento->dep_pai_cod->ViewCustomAttributes = "";

			// dep_cod
			$departamento->dep_cod->ViewValue = $departamento->dep_cod->CurrentValue;
			$departamento->dep_cod->CssStyle = "";
			$departamento->dep_cod->CssClass = "";
			$departamento->dep_cod->ViewCustomAttributes = "";

			// dep_nom
			$departamento->dep_nom->ViewValue = $departamento->dep_nom->CurrentValue;
			$departamento->dep_nom->CssStyle = "";
			$departamento->dep_nom->CssClass = "";
			$departamento->dep_nom->ViewCustomAttributes = "";

			// dep_abr
			$departamento->dep_abr->ViewValue = $departamento->dep_abr->CurrentValue;
			$departamento->dep_abr->CssStyle = "";
			$departamento->dep_abr->CssClass = "";
			$departamento->dep_abr->ViewCustomAttributes = "";

			// dep_pob
			$departamento->dep_pob->ViewValue = $departamento->dep_pob->CurrentValue;
			$departamento->dep_pob->CssStyle = "";
			$departamento->dep_pob->CssClass = "";
			$departamento->dep_pob->ViewCustomAttributes = "";

			// dep_hom
			$departamento->dep_hom->ViewValue = $departamento->dep_hom->CurrentValue;
			$departamento->dep_hom->CssStyle = "";
			$departamento->dep_hom->CssClass = "";
			$departamento->dep_hom->ViewCustomAttributes = "";

			// dep_muj
			$departamento->dep_muj->ViewValue = $departamento->dep_muj->CurrentValue;
			$departamento->dep_muj->CssStyle = "";
			$departamento->dep_muj->CssClass = "";
			$departamento->dep_muj->ViewCustomAttributes = "";

			// dep_viv
			$departamento->dep_viv->ViewValue = $departamento->dep_viv->CurrentValue;
			$departamento->dep_viv->CssStyle = "";
			$departamento->dep_viv->CssClass = "";
			$departamento->dep_viv->ViewCustomAttributes = "";

			// dep_pai_cod
			$departamento->dep_pai_cod->HrefValue = "";
			$departamento->dep_pai_cod->TooltipValue = "";

			// dep_cod
			$departamento->dep_cod->HrefValue = "";
			$departamento->dep_cod->TooltipValue = "";

			// dep_nom
			$departamento->dep_nom->HrefValue = "";
			$departamento->dep_nom->TooltipValue = "";

			// dep_abr
			$departamento->dep_abr->HrefValue = "";
			$departamento->dep_abr->TooltipValue = "";

			// dep_pob
			$departamento->dep_pob->HrefValue = "";
			$departamento->dep_pob->TooltipValue = "";

			// dep_hom
			$departamento->dep_hom->HrefValue = "";
			$departamento->dep_hom->TooltipValue = "";

			// dep_muj
			$departamento->dep_muj->HrefValue = "";
			$departamento->dep_muj->TooltipValue = "";

			// dep_viv
			$departamento->dep_viv->HrefValue = "";
			$departamento->dep_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($departamento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$departamento->Row_Rendered();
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
