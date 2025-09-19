import sys
import json
from rdkit import Chem
from rdkit.Chem import Descriptors
from rdkit.Chem import Lipinski

def is_substrate(mol, enzyme):
    if mol is None:
        return None

    mw = Descriptors.MolWt(mol)
    logp = Descriptors.MolLogP(mol)
    aromatic_rings = Lipinski.NumAromaticRings(mol)

    # Rule-based predictions (simplified for demo purposes)
    if enzyme == "CYP3A4":
        prediction = mw >= 250 and logp >= 1
    elif enzyme == "CYP2D6":
        prediction = 200 < mw < 500 and aromatic_rings >= 1
    elif enzyme == "CYP2C9":
        prediction = logp <= 3.5
    else:
        prediction = False

    return {
        "prediction": bool(prediction),
        "mw": round(mw, 2),
        "logp": round(logp, 2),
        "aromatic_rings": aromatic_rings
    }

def main():
    if len(sys.argv) < 2:
        print(json.dumps({"error": "No SMILES provided"}))
        sys.exit(1)

    smiles = sys.argv[1]
    mol = Chem.MolFromSmiles(smiles)

    if mol is None:
        print(json.dumps({"error": "Invalid SMILES"}))
        sys.exit(1)

    enzymes = ["CYP3A4", "CYP2D6", "CYP2C9"]
    result = {}

    for enzyme in enzymes:
        result[enzyme] = is_substrate(mol, enzyme)

    print(json.dumps(result))

if __name__ == "__main__":
    main()
