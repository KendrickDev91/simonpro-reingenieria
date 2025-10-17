<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proceso_tipoinfo.php" ?>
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
$proceso_tipo_delete = new cproceso_tipo_delete();
$Page =& $proceso_tipo_delete;

// Page init
$proceso_tipo_delete->Page_Init();

// Page main
$proceso_tipo_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var proceso_tipo_delete = new ew_Page("proceso_tipo_delete");

// page properties
proceso_tipo_delete.PageID = "delete"; // page ID
proceso_tipo_delete.FormID = "fproceso_tipodelete"; // form ID
var EW_PAGE_ID = proceso_tipo_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
proceso_tipo_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proceso_tipo_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proceso_tipo_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $proceso_tipo_delete->LoadRecordset())
	$proceso_tipo_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($proceso_tipo_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$proceso_tipo_delete->Page_Terminate("proceso_tipolist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proceso_tipo->TableCaption() ?><br><br>
<a href="<?php echo $proceso_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proceso_tipo_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="proceso_tipo">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($proceso_tipo_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $proceso_tipo->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $proceso_tipo->prt_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $proceso_tipo->prt_nom->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$proceso_tipo_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$proceso_tipo_delete->lRecCnt++;

	// Set row properties
	$proceso_tipo->CssClass = "";
	$proceso_tipo->CssStyle = "";
	$proceso_tipo->RowAttrs = array();
	$proceso_tipo->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$proceso_tipo_delete->LoadRowValues($rs);

	// Render row
	$proceso_tipo_delete->RenderRow();
?>
	<tr<?php echo $proceso_tipo->RowAttributes() ?>>
		<td<?php echo $proceso_tipo->prt_cod->CellAttributes() ?>>
<div<?php echo $proceso_tipo->prt_cod->ViewAttributes() ?>><?php echo $proceso_tipo->prt_cod->ListViewValue() ?></div></td>
		<td<?php echo $proceso_tipo->prt_nom->CellAttributes() ?>>
<div<?php echo $proceso_tipo->prt_nom->ViewAttributes() ?>><?php echo $proceso_tipo->prt_nom->ListViewValue() ?></div></td>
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
$proceso_tipo_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cproceso_tipo_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'proceso_tipo';

	// Page object name
	var $PageObjName = 'proceso_tipo_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proceso_tipo;
		if ($proceso_tipo->UseTokenInUrl) $PageUrl .= "t=" . $proceso_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $proceso_tipo;
		if ($proceso_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($proceso_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proceso_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproceso_tipo_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proceso_tipo)
		$GLOBALS["proceso_tipo"] = new cproceso_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proceso_tipo', TRUE);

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
		global $proceso_tipo;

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
		global $Language, $proceso_tipo;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["prt_cod"] <> "") {
			$proceso_tipo->prt_cod->setQueryStringValue($_GET["prt_cod"]);
			if (!is_numeric($proceso_tipo->prt_cod->QueryStringValue))
				$this->Page_Terminate("proceso_tipolist.php"); // Prevent SQL injection, exit
			$sKey .= $proceso_tipo->prt_cod->QueryStringValue;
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
			$this->Page_Terminate("proceso_tipolist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("proceso_tipolist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`prt_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in proceso_tipo class, proceso_tipoinfo.php

		$proceso_tipo->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$proceso_tipo->CurrentAction = $_POST["a_delete"];
		} else {
			$proceso_tipo->CurrentAction = "I"; // Display record
		}
		switch ($proceso_tipo->CurrentAction) {
			case "D": // Delete
				$proceso_tipo->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($proceso_tipo->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $proceso_tipo;
		$DeleteRows = TRUE;
		$sWrkFilter = $proceso_tipo->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in proceso_tipo class, proceso_tipoinfo.php

		$proceso_tipo->CurrentFilter = $sWrkFilter;
		$sSql = $proceso_tipo->SQL();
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
				$DeleteRows = $proceso_tipo->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['prt_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($proceso_tipo->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($proceso_tipo->CancelMessage <> "") {
				$this->setMessage($proceso_tipo->CancelMessage);
				$proceso_tipo->CancelMessage = "";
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
				$proceso_tipo->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $proceso_tipo;

		// Call Recordset Selecting event
		$proceso_tipo->Recordset_Selecting($proceso_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $proceso_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$proceso_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proceso_tipo;
		$sFilter = $proceso_tipo->KeyFilter();

		// Call Row Selecting event
		$proceso_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proceso_tipo->CurrentFilter = $sFilter;
		$sSql = $proceso_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proceso_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proceso_tipo;
		$proceso_tipo->prt_cod->setDbValue($rs->fields('prt_cod'));
		$proceso_tipo->prt_nom->setDbValue($rs->fields('prt_nom'));
		$proceso_tipo->prt_obs->setDbValue($rs->fields('prt_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proceso_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$proceso_tipo->Row_Rendering();

		// Common render codes for all row types
		// prt_cod

		$proceso_tipo->prt_cod->CellCssStyle = ""; $proceso_tipo->prt_cod->CellCssClass = "";
		$proceso_tipo->prt_cod->CellAttrs = array(); $proceso_tipo->prt_cod->ViewAttrs = array(); $proceso_tipo->prt_cod->EditAttrs = array();

		// prt_nom
		$proceso_tipo->prt_nom->CellCssStyle = ""; $proceso_tipo->prt_nom->CellCssClass = "";
		$proceso_tipo->prt_nom->CellAttrs = array(); $proceso_tipo->prt_nom->ViewAttrs = array(); $proceso_tipo->prt_nom->EditAttrs = array();
		if ($proceso_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// prt_cod
			$proceso_tipo->prt_cod->ViewValue = $proceso_tipo->prt_cod->CurrentValue;
			$proceso_tipo->prt_cod->CssStyle = "";
			$proceso_tipo->prt_cod->CssClass = "";
			$proceso_tipo->prt_cod->ViewCustomAttributes = "";

			// prt_nom
			$proceso_tipo->prt_nom->ViewValue = $proceso_tipo->prt_nom->CurrentValue;
			$proceso_tipo->prt_nom->CssStyle = "";
			$proceso_tipo->prt_nom->CssClass = "";
			$proceso_tipo->prt_nom->ViewCustomAttributes = "";

			// prt_cod
			$proceso_tipo->prt_cod->HrefValue = "";
			$proceso_tipo->prt_cod->TooltipValue = "";

			// prt_nom
			$proceso_tipo->prt_nom->HrefValue = "";
			$proceso_tipo->prt_nom->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($proceso_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proceso_tipo->Row_Rendered();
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
